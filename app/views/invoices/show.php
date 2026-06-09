<?php
declare(strict_types=1);

$invoiceNumber = 'GC-' . str_pad((string) $invoice['CodFact'], 4, '0', STR_PAD_LEFT);
$parcelCount = max(1, count($parcels));
$total = (float) $invoice['MontantFact'];
$unitPrice = $total / $parcelCount;
$reste = max(0, (float) ($invoice['ResteAPayer'] ?? 0));
$paid = $reste <= 0;
$subtotal = $total / 1.2;
$tax = $total - $subtotal;
$shouldPrint = ($_GET['print'] ?? '') === '1';
$invoiceDate = date('d/m/Y', strtotime((string) $invoice['DateFact']));
$qrMessage = 'Merci pour votre confiance';
$qrText = "{$invoiceNumber}\n{$invoiceDate}\n{$qrMessage}";
$backUrl = $backUrl ?? $config['base_url'] . '/invoices';
$backLabel = $backLabel ?? 'Retour';

function invoice_qr_gf_multiply(int $x, int $y): int
{
    static $exp = null;
    static $log = null;

    if ($exp === null || $log === null) {
        $exp = array_fill(0, 512, 0);
        $log = array_fill(0, 256, 0);
        $value = 1;
        for ($i = 0; $i < 255; $i++) {
            $exp[$i] = $value;
            $log[$value] = $i;
            $value <<= 1;
            if ($value & 0x100) {
                $value ^= 0x11D;
            }
        }
        for ($i = 255; $i < 512; $i++) {
            $exp[$i] = $exp[$i - 255];
        }
    }

    if ($x === 0 || $y === 0) {
        return 0;
    }

    return $exp[$log[$x] + $log[$y]];
}

function invoice_qr_rs_generator(int $degree): array
{
    $poly = [1];
    $root = 1;

    for ($i = 0; $i < $degree; $i++) {
        $next = array_fill(0, count($poly) + 1, 0);
        foreach ($poly as $index => $coeff) {
            $next[$index] ^= invoice_qr_gf_multiply($coeff, 1);
            $next[$index + 1] ^= invoice_qr_gf_multiply($coeff, $root);
        }
        $poly = $next;
        $root = invoice_qr_gf_multiply($root, 2);
    }

    return $poly;
}

function invoice_qr_error_correction(array $data, int $degree): array
{
    $generator = invoice_qr_rs_generator($degree);
    $remainder = array_fill(0, $degree, 0);

    foreach ($data as $byte) {
        $factor = $byte ^ $remainder[0];
        array_shift($remainder);
        $remainder[] = 0;

        for ($i = 0; $i < $degree; $i++) {
            $remainder[$i] ^= invoice_qr_gf_multiply($generator[$i + 1], $factor);
        }
    }

    return $remainder;
}

function invoice_qr_append_bits(array &$bits, int $value, int $length): void
{
    for ($i = $length - 1; $i >= 0; $i--) {
        $bits[] = (($value >> $i) & 1) === 1;
    }
}

function invoice_qr_format_bits(int $mask): int
{
    $data = (1 << 3) | $mask; // Error correction L, mask pattern.
    $rem = $data;
    for ($i = 0; $i < 10; $i++) {
        $rem = ($rem << 1) ^ (($rem >> 9) * 0x537);
    }

    return (($data << 10) | $rem) ^ 0x5412;
}

function invoice_qr_matrix(string $text): array
{
    $version = 3;
    $size = 17 + 4 * $version;
    $dataCodewords = 55;
    $eccCodewords = 15;
    $mask = 0;
    $bytes = array_values(unpack('C*', $text));

    if (count($bytes) > 53) {
        $bytes = array_slice($bytes, 0, 53);
    }

    $bits = [];
    invoice_qr_append_bits($bits, 0x4, 4);
    invoice_qr_append_bits($bits, count($bytes), 8);
    foreach ($bytes as $byte) {
        invoice_qr_append_bits($bits, $byte, 8);
    }
    for ($i = 0; $i < min(4, $dataCodewords * 8 - count($bits)); $i++) {
        $bits[] = false;
    }
    while (count($bits) % 8 !== 0) {
        $bits[] = false;
    }

    $data = [];
    for ($i = 0; $i < count($bits); $i += 8) {
        $byte = 0;
        for ($j = 0; $j < 8; $j++) {
            $byte = ($byte << 1) | ($bits[$i + $j] ? 1 : 0);
        }
        $data[] = $byte;
    }
    for ($pad = 0xEC; count($data) < $dataCodewords; $pad ^= 0xFD) {
        $data[] = $pad;
    }

    $codewords = array_merge($data, invoice_qr_error_correction($data, $eccCodewords));
    $matrix = array_fill(0, $size, array_fill(0, $size, false));
    $reserved = array_fill(0, $size, array_fill(0, $size, false));

    $set = static function (int $row, int $col, bool $dark, bool $reserve = true) use (&$matrix, &$reserved, $size): void {
        if ($row < 0 || $row >= $size || $col < 0 || $col >= $size) {
            return;
        }
        $matrix[$row][$col] = $dark;
        if ($reserve) {
            $reserved[$row][$col] = true;
        }
    };

    $finder = static function (int $row, int $col) use ($set, $size): void {
        for ($dy = -1; $dy <= 7; $dy++) {
            for ($dx = -1; $dx <= 7; $dx++) {
                $r = $row + $dy;
                $c = $col + $dx;
                if ($r < 0 || $r >= $size || $c < 0 || $c >= $size) {
                    continue;
                }
                $dark = $dx >= 0 && $dx <= 6 && $dy >= 0 && $dy <= 6
                    && ($dx === 0 || $dx === 6 || $dy === 0 || $dy === 6 || ($dx >= 2 && $dx <= 4 && $dy >= 2 && $dy <= 4));
                $set($r, $c, $dark);
            }
        }
    };

    $finder(0, 0);
    $finder(0, $size - 7);
    $finder($size - 7, 0);

    for ($i = 8; $i < $size - 8; $i++) {
        $set(6, $i, $i % 2 === 0);
        $set($i, 6, $i % 2 === 0);
    }

    for ($dy = -2; $dy <= 2; $dy++) {
        for ($dx = -2; $dx <= 2; $dx++) {
            $dark = max(abs($dx), abs($dy)) !== 1;
            $set(22 + $dy, 22 + $dx, $dark);
        }
    }

    for ($i = 0; $i <= 8; $i++) {
        if ($i !== 6) {
            $set(8, $i, false);
            $set($i, 8, false);
        }
    }
    for ($i = 0; $i < 8; $i++) {
        $set(8, $size - 1 - $i, false);
        $set($size - 1 - $i, 8, false);
    }
    $set($size - 8, 8, true);

    $dataBits = [];
    foreach ($codewords as $byte) {
        invoice_qr_append_bits($dataBits, $byte, 8);
    }

    $bitIndex = 0;
    for ($right = $size - 1; $right >= 1; $right -= 2) {
        if ($right === 6) {
            $right--;
        }
        for ($vert = 0; $vert < $size; $vert++) {
            $row = (($right + 1) & 2) === 0 ? $size - 1 - $vert : $vert;
            for ($j = 0; $j < 2; $j++) {
                $col = $right - $j;
                if ($reserved[$row][$col]) {
                    continue;
                }
                $dark = $bitIndex < count($dataBits) && $dataBits[$bitIndex];
                $bitIndex++;
                if (($row + $col) % 2 === 0) {
                    $dark = !$dark;
                }
                $set($row, $col, $dark, false);
            }
        }
    }

    $format = invoice_qr_format_bits($mask);
    $bit = static fn (int $i): bool => (($format >> $i) & 1) !== 0;
    for ($i = 0; $i <= 5; $i++) {
        $set(8, $i, $bit($i));
    }
    $set(8, 7, $bit(6));
    $set(8, 8, $bit(7));
    $set(7, 8, $bit(8));
    for ($i = 9; $i < 15; $i++) {
        $set(14 - $i, 8, $bit($i));
    }
    for ($i = 0; $i < 8; $i++) {
        $set($size - 1 - $i, 8, $bit($i));
    }
    for ($i = 8; $i < 15; $i++) {
        $set(8, $size - 15 + $i, $bit($i));
    }
    $set($size - 8, 8, true);

    return $matrix;
}

function invoice_qr_svg(string $text): string
{
    $matrix = invoice_qr_matrix($text);
    $size = count($matrix);
    $quiet = 4;
    $viewBox = $size + $quiet * 2;
    $rects = '';

    foreach ($matrix as $row => $cols) {
        foreach ($cols as $col => $isDark) {
            if ($isDark) {
                $rects .= '<rect x="' . ($col + $quiet) . '" y="' . ($row + $quiet) . '" width="1" height="1"/>';
            }
        }
    }

    $label = htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
    return '<svg class="invoice-qr-svg" viewBox="0 0 ' . $viewBox . ' ' . $viewBox . '" shape-rendering="crispEdges" role="img" aria-label="' . $label . '" xmlns="http://www.w3.org/2000/svg"><title>' . $label . '</title><rect width="' . $viewBox . '" height="' . $viewBox . '" fill="#fff"/><g fill="#000">' . $rects . '</g></svg>';
}
?>
<!doctype html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($invoiceNumber) ?> - Facture</title>
    <link href="<?= $config['base_url'] ?>/assets/css/app.css?v=20260519h" rel="stylesheet">
</head>
<body class="invoice-body">
    <div class="invoice-toolbar">
        <a href="<?= htmlspecialchars($backUrl) ?>" class="invoice-back"><?= htmlspecialchars($backLabel) ?></a>
        <button type="button" onclick="window.print()">Telecharger / PDF</button>
    </div>

    <main class="invoice-paper invoice-modern">
        <header class="invoice-modern-header">
            <div class="invoice-brand">
                <div class="invoice-brand-icon">GC</div>
                <div>
                    <h1>GoColis</h1>
                    <p>Societe de livraison de colis</p>
                    <span>contact@gocolis.ci | 01 23 45 67 89</span>
                </div>
            </div>
            <div class="invoice-number-block">
                <h2><?= htmlspecialchars($invoiceNumber) ?></h2>
                <strong>FACTURE</strong>
                <span>Emise le <?= $invoiceDate ?></span>
                <div class="invoice-modern-qr" aria-label="Code facture">
                    <?= invoice_qr_svg($qrText) ?>
                </div>
            </div>
        </header>

        <section class="invoice-info-grid">
            <div class="invoice-info-card">
                <span class="invoice-label">Facturer a</span>
                <strong><?= htmlspecialchars($invoice['NomClt']) ?></strong>
                <p><?= htmlspecialchars($invoice['TelClt']) ?></p>
                <p><?= htmlspecialchars($invoice['AdresseClt']) ?></p>
            </div>
            <div class="invoice-status-card">
                <span class="invoice-label">Statut</span>
                <strong class="<?= $paid ? 'is-paid' : 'is-open' ?>"><?= $paid ? 'Paye' : 'A regler' ?></strong>
                <p>Commande #<?= (int) $invoice['CodCmde'] ?></p>
                <p><?= htmlspecialchars($invoice['StatutCmde']) ?></p>
            </div>
        </section>

        <section class="invoice-address-grid">
            <div>
                <span class="invoice-label">Adresse depart</span>
                <p><?= htmlspecialchars($invoice['AdresseDepart']) ?></p>
            </div>
            <div>
                <span class="invoice-label">Adresse livraison</span>
                <p><?= htmlspecialchars($invoice['AdresseArrive']) ?></p>
            </div>
        </section>

        <table class="invoice-table invoice-modern-table">
            <thead>
                <tr>
                    <th>Description du colis</th>
                    <th>Poids (kg)</th>
                    <th>Volume (m3)</th>
                    <th>Categorie</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($parcels as $parcel): ?>
                    <tr>
                        <td><?= htmlspecialchars((string) ($parcel['DescriptionColis'] ?: 'Livraison colis')) ?></td>
                        <td><?= number_format((float) $parcel['PoidsColis'], 2, ',', ' ') ?></td>
                        <td><?= number_format((float) $parcel['VolumeColis'], 2, ',', ' ') ?></td>
                        <td>Standard</td>
                    </tr>
                <?php endforeach; ?>
                <tr class="invoice-table-total">
                    <td>Total</td>
                    <td><?= number_format((float) $totalPoids, 2, ',', ' ') ?> kg</td>
                    <td colspan="2"><?= $parcelCount ?> colis</td>
                </tr>
            </tbody>
        </table>

        <section class="invoice-summary">
            <div class="invoice-summary-box">
                <div><span>Sous-total HT</span><strong><?= number_format($subtotal, 2, ',', ' ') ?> FCFA</strong></div>
                <div><span>TVA 20%</span><strong><?= number_format($tax, 2, ',', ' ') ?> FCFA</strong></div>
                <?php if ($reste > 0): ?>
                    <div><span>Reste a payer</span><strong><?= number_format($reste, 2, ',', ' ') ?> FCFA</strong></div>
                <?php endif; ?>
                <div class="invoice-summary-total"><span>Total TTC</span><strong><?= number_format($total, 2, ',', ' ') ?> FCFA</strong></div>
            </div>
        </section>

        <footer class="invoice-modern-footer">
            <div>
                <strong>GoColis SARL</strong>
                <span>SIRET : 123 456 789 00012 - TVA : FR12 123456789</span>
                <span>Merci de conserver ce document pour vos archives.</span>
            </div>
            <div class="invoice-print-meta">
                <span>Imprime le <?= date('d/m/Y H:i') ?></span>
                <strong>Page 1/1</strong>
            </div>
        </footer>
    </main>
    <?php if ($shouldPrint): ?>
        <script>
            window.addEventListener('load', function () {
                window.print();
            });
        </script>
    <?php endif; ?>
</body>
</html>
