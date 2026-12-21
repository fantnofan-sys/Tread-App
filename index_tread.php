<?php
declare(strict_types=1);

/**
 * ============================================================================
 * TREAD CONTOUR SPEC GENERATOR — FLEKSIBEL 1–5 COMPD (PHP NATIVE + JSON)
 * ============================================================================
 */
require_once __DIR__ . '/engine_tread.php';

function h(mixed $v): string
{
    return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8');
}

function jsonResponse(array $payload, int $statusCode = 200): never
{
    http_response_code($statusCode);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($payload, JSON_UNESCAPED_UNICODE);
    exit;
}

/** Preset 1: Simetris 3 Compd (TT3337-1) */
function getSymmetricPreset(): array
{
    return [
        'tread_type'     => 'symmetric',
        'meta'           => [
            'die_no'        => 'TT3337-1',
            'code_no'       => 'TBE311',
            'splice_cement' => 'Z403, 4%',
            'cap_extruder'  => '200',
        ],
        'ut_enabled'     => 1,
        'ut_ga'          => 1.5,
        'base_enabled'   => 0,
        'base_ga'        => 1.5,
        'wt_enabled'     => 1,
        'wing_same'      => 1,
        'crown_segments' => [22, 22, 20, 19, 16],
        'crown_cap_gas'  => [6.3, 7.8, 8.0, 9.1, 9.1, 8.0],
        'wing_right'     => ['segments' => [10, 8], 'ut_stop_seg' => 1, 'tip_ga' => 0.5],
        'wing_left'      => ['segments' => [10, 8], 'ut_stop_seg' => 1, 'tip_ga' => 0.5],
        'antenna'        => ['enabled' => 0, 'mode' => 'merge_ut', 'offset_cl' => 10, 'width' => 2, 'area_mode' => 'tot_ga'],
        'compounds'      => [
            'ant'  => ['code_no' => 'TBE311', 'compd' => '',       'length' => 2100, 'no' => 1, 'grav' => 1.175],
            'base' => ['code_no' => 'TBE311', 'compd' => '',       'length' => 2100, 'no' => 1, 'grav' => 1.114],
            'cap'  => ['code_no' => 'TBE311', 'compd' => '25A09E', 'length' => 2100, 'no' => 1, 'grav' => 1.176],
            'ut'   => ['code_no' => 'TBE311', 'compd' => 'Z149E',  'length' => 2100, 'no' => 1, 'grav' => 1.104],
            'wt'   => ['code_no' => 'TBE311', 'compd' => 'Z140E',  'length' => 2100, 'no' => 1, 'grav' => 1.098],
        ],
    ];
}

/** Preset 2: Asimetris 3 Compd + Antena Gabung UT (TTA3390-0) */
function getAsymmetricPreset(): array
{
    return [
        'tread_type'     => 'asymmetric',
        'meta'           => [
            'die_no'        => 'TTA3390-0',
            'code_no'       => 'TBE74A',
            'splice_cement' => 'Z403, 4%',
            'cap_extruder'  => '200',
        ],
        'ut_enabled'     => 1,
        'ut_ga'          => 1.0,
        'base_enabled'   => 0,
        'base_ga'        => 1.5,
        'wt_enabled'     => 1,
        'wing_same'      => 1,
        'crown_segments' => [10, 9, 9, 10, 10, 10, 10, 10, 10, 6, 6, 10, 10, 10, 10, 10, 10, 9, 9, 10],
        'crown_cap_gas'  => [5.7, 6.8, 6.8, 6.8, 5.7, 5.0, 5.5, 5.5, 5.5, 5.5, 5.5, 5.5, 5.5, 5.5, 5.5, 5.0, 5.7, 6.8, 6.8, 6.8, 5.7],
        'wing_right'     => ['segments' => [8, 8], 'ut_stop_seg' => 1, 'tip_ga' => 0.5],
        'wing_left'      => ['segments' => [8, 8], 'ut_stop_seg' => 1, 'tip_ga' => 0.5],
        'antenna'        => ['enabled' => 1, 'mode' => 'merge_ut', 'offset_cl' => 10, 'width' => 2, 'area_mode' => 'tot_ga'],
        'compounds'      => [
            'ant'  => ['code_no' => 'TBE74A', 'compd' => '',      'length' => 1873, 'no' => 1, 'grav' => 1.175],
            'base' => ['code_no' => 'TBE74A', 'compd' => '',      'length' => 1873, 'no' => 1, 'grav' => 1.114],
            'cap'  => ['code_no' => 'TBE74A', 'compd' => '26A61', 'length' => 1873, 'no' => 1, 'grav' => 1.190],
            'ut'   => ['code_no' => 'TBE74A', 'compd' => 'Z149E', 'length' => 1873, 'no' => 1, 'grav' => 1.104],
            'wt'   => ['code_no' => 'TBE74A', 'compd' => 'Z140E', 'length' => 1873, 'no' => 1, 'grav' => 1.098],
        ],
    ];
}

/** Preset 3: Asimetris 5 Compd — Antena Mandiri + Base + Cap + UT + WT (TTA9999-0) */
function getFiveCompPreset(): array
{
    return [
        'tread_type'     => 'asymmetric',
        'meta'           => [
            'die_no'        => 'TTA9999-0',
            'code_no'       => 'TGA6052B',
            'splice_cement' => 'Z403, 4%',
            'cap_extruder'  => '200',
        ],
        'ut_enabled'     => 1,
        'ut_ga'          => 0.6,
        'base_enabled'   => 1,
        'base_ga'        => 1.5,
        'wt_enabled'     => 1,
        'wing_same'      => 1,
        'crown_segments' => [11, 20, 22, 60, 63, 19, 20, 11],
        'crown_cap_gas'  => [3.7, 5.2, 5.2, 4.7, 4.4, 4.7, 5.2, 5.2, 3.7],
        'wing_right'     => ['segments' => [9, 7], 'ut_stop_seg' => 1, 'tip_ga' => 0.5],
        'wing_left'      => ['segments' => [9, 7], 'ut_stop_seg' => 1, 'tip_ga' => 0.5],
        'antenna'        => ['enabled' => 1, 'mode' => 'standalone', 'offset_cl' => 5, 'width' => 2, 'area_mode' => 'tot_ga'],
        'compounds'      => [
            'ant'  => ['code_no' => 'TGA6052B', 'compd' => '26A39', 'length' => 2335, 'no' => 1, 'grav' => 1.175],
            'base' => ['code_no' => 'TGA6052B', 'compd' => 'Z058E', 'length' => 2335, 'no' => 1, 'grav' => 1.114],
            'cap'  => ['code_no' => 'TGA6052B', 'compd' => 'Z108E', 'length' => 2335, 'no' => 1, 'grav' => 1.227],
            'ut'   => ['code_no' => 'TGA6052B', 'compd' => 'Z149E', 'length' => 2335, 'no' => 1, 'grav' => 1.104],
            'wt'   => ['code_no' => 'TGA6052B', 'compd' => 'Z140E', 'length' => 2335, 'no' => 1, 'grav' => 1.098],
        ],
    ];
}

function normalizeWingPayload(array $w, array $fallback): array
{
    if (isset($w['segments']) && is_array($w['segments'])) {
        $segs   = array_values(array_map('floatval', $w['segments']));
        $utStop = max(0, min(count($segs), (int)($w['ut_stop_seg'] ?? 1)));
    } elseif (isset($w['inner_w']) || isset($w['outer_w'])) {
        $inW  = max(0.0, (float)($w['inner_w'] ?? 0));
        $outW = max(0.0, (float)($w['outer_w'] ?? 0));
        $segs = [];
        if ($inW > 0) $segs[] = $inW;
        if ($outW > 0) $segs[] = $outW;
        if (empty($segs)) $segs = $fallback['segments'];
        $utStop = ($inW > 0) ? 1 : 0;
    } else {
        $segs   = $fallback['segments'];
        $utStop = $fallback['ut_stop_seg'];
    }

    return [
        'segments'    => $segs,
        'ut_stop_seg' => $utStop,
        'tip_ga'      => max(0.0, (float)($w['tip_ga'] ?? $fallback['tip_ga'])),
    ];
}

function normalizePayload(array $decoded, array $base): array
{
    $data = $base;
    $data['tread_type'] = (($decoded['tread_type'] ?? 'symmetric') === 'asymmetric') ? 'asymmetric' : 'symmetric';

    $m = $decoded['meta'] ?? [];
    $data['meta'] = [
        'die_no'        => trim((string)($m['die_no'] ?? '')),
        'code_no'       => trim((string)($m['code_no'] ?? '')),
        'splice_cement' => trim((string)($m['splice_cement'] ?? 'Z403, 4%')),
        'cap_extruder'  => (($m['cap_extruder'] ?? '200') === '150') ? '150' : '200',
    ];

    $data['ut_enabled']   = !empty($decoded['ut_enabled']) ? 1 : 0;
    $data['ut_ga']        = max(0.0, (float)($decoded['ut_ga'] ?? 0));
    $data['base_enabled'] = !empty($decoded['base_enabled']) ? 1 : 0;
    $data['base_ga']      = max(0.0, (float)($decoded['base_ga'] ?? 0));

    if (array_key_exists('wt_enabled', $decoded)) {
        $data['wt_enabled'] = !empty($decoded['wt_enabled']) ? 1 : 0;
    } else {
        $oldEn = !empty($decoded['wing_right']['enabled']) || !empty($decoded['wing_left']['enabled']);
        $data['wt_enabled'] = $oldEn ? 1 : 0;
    }

    $data['wing_same']      = array_key_exists('wing_same', $decoded) ? (!empty($decoded['wing_same']) ? 1 : 0) : 1;
    $data['crown_segments'] = array_map('floatval', $decoded['crown_segments'] ?? []);
    $data['crown_cap_gas']  = array_map('floatval', $decoded['crown_cap_gas'] ?? []);

    $data['wing_right'] = normalizeWingPayload($decoded['wing_right'] ?? [], $base['wing_right']);
    $data['wing_left']  = normalizeWingPayload($decoded['wing_left'] ?? [], $base['wing_left']);

    $ant = $decoded['antenna'] ?? [];
    $data['antenna'] = [
        'enabled'   => !empty($ant['enabled']) ? 1 : 0,
        'mode'      => (($ant['mode'] ?? 'merge_ut') === 'standalone') ? 'standalone' : 'merge_ut',
        'offset_cl' => (float)($ant['offset_cl'] ?? 0),
        'width'     => max(0.0, (float)($ant['width'] ?? 2)),
        'area_mode' => (($ant['area_mode'] ?? 'tot_ga') === 'cap_ga') ? 'cap_ga' : 'tot_ga',
    ];

    $headerCode = $data['meta']['code_no'];
    $comps      = $decoded['compounds'] ?? [];
    foreach (['ant', 'base', 'cap', 'ut', 'wt'] as $ck) {
        $c = $comps[$ck] ?? $base['compounds'][$ck];
        $data['compounds'][$ck] = [
            'code_no' => $headerCode !== '' ? $headerCode : trim((string)($c['code_no'] ?? '')),
            'compd'   => trim((string)($c['compd'] ?? '')),
            'length'  => (float)($c['length'] ?? 0),
            'no'      => (int)($c['no'] ?? 1),
            'grav'    => (float)($c['grav'] ?? 1.0),
        ];
    }

    return $data;
}

function renderTreadSheetHtml(array $data, array $res, string $svgSheet): string
{
    $rows      = $res['table_rows'] ?? [];
    $utGaTxt   = number_format((float)$res['ut_ga'], 1, '.', '');
    $utWTxt    = rtrim(rtrim(number_format((float)$res['ut_width'], 1, '.', ''), '0'), '.');
    $baseGaTxt = number_format((float)$res['base_ga'], 1, '.', '');
    $baseWTxt  = rtrim(rtrim(number_format((float)$res['base_width'], 1, '.', ''), '0'), '.');

    ob_start();
    ?>
    <div class="spec-sheet">
        <table class="spec-table">
            <thead>
                <tr>
                    <th style="width:18%;">TREAD SLAB</th>
                    <th style="width:11%;">CODE NO.</th>
                    <th style="width:16%;">COMP'D</th>
                    <th style="width:9%;">WIDTH</th>
                    <th style="width:9%;">LENGTH</th>
                    <th style="width:11%;">Sec.Area cm&sup2;</th>
                    <th style="width:10%;">Volume cc</th>
                    <th style="width:8%;">Weight kg</th>
                    <th style="width:3%;">NO.</th>
                    <th style="width:5%;">GRAV.</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($rows as $r): ?>
                <tr>
                    <td class="left"><?= h($r['name']) ?></td>
                    <td><?= h($r['code_no']) ?></td>
                    <td><?= h($r['compd']) ?></td>
                    <td><?= number_format((float)$r['width_mm'], 1, '.', '') ?></td>
                    <td><?= number_format((float)$r['length'], 0, '.', '') ?></td>
                    <td><?= number_format((float)$r['sec_area_cm2'], 3, '.', '') ?></td>
                    <td><?= number_format((float)$r['volume_cc'], 3, '.', '') ?></td>
                    <td><?= number_format((float)$r['weight_kg'], 3, '.', '') ?></td>
                    <td><?= (int)$r['no'] ?></td>
                    <td><?= number_format((float)$r['grav'], 3, '.', '') ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <div class="tread-contour-box">
            <div class="tread-die-line">
                <strong>DIE No. :</strong> &nbsp;&nbsp;<?= h($data['meta']['die_no']) ?>
            </div>
            <div class="tread-contour-svg"><?= $svgSheet ?></div>
            <div class="tread-footer-line">
                <div><strong>Splice Cement:</strong> &nbsp;<?= h($data['meta']['splice_cement']) ?></div>
                <div style="display:flex;gap:18px;flex-wrap:wrap;">
                    <?php if (!empty($res['base_enabled']) && (float)$res['base_ga'] > 0): ?>
                        <div><strong>Base Tread</strong> &nbsp;<?= h($baseGaTxt) ?> GA X <?= h($baseWTxt) ?> Width</div>
                    <?php endif; ?>
                    <?php if (!empty($res['ut_enabled']) && (float)$res['ut_ga'] > 0): ?>
                        <div><strong>Under Tread</strong> &nbsp;<?= h($utGaTxt) ?> GA X <?= h($utWTxt) ?> Width</div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
    <?php
    return (string)ob_get_clean();
}

$defaultState = getSymmetricPreset();
$data = $defaultState;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['ajax_action'])) {
    $ajaxAction = (string)$_POST['ajax_action'];

    if (isset($_POST['payload_json'])) {
        $decoded = json_decode((string)$_POST['payload_json'], true);
        if (is_array($decoded)) {
            $data = normalizePayload($decoded, $defaultState);
        }
    }

    if ($ajaxAction === 'live_preview') {
        $res = TreadEngine::calculate($data);
        $summaryRows = [];
        foreach ($res['table_rows'] as $row) {
            $summaryRows[] = [
                'name'         => $row['name'],
                'width_mm'     => number_format((float)$row['width_mm'], 1, '.', ''),
                'sec_area_cm2' => number_format((float)$row['sec_area_cm2'], 3, '.', ''),
                'volume_cc'    => number_format((float)$row['volume_cc'], 3, '.', ''),
                'weight_kg'    => number_format((float)$row['weight_kg'], 3, '.', ''),
            ];
        }

        jsonResponse([
            'ok'               => true,
            'errors'           => $res['errors'],
            'is_half_draw'     => $res['is_half_draw'],
            'antenna_mode'     => $res['antenna_mode'],
            'total_width'      => number_format((float)$res['total_width'], 1, '.', ''),
            'crown_width'      => number_format((float)$res['crown_width'], 1, '.', ''),
            'ut_width'         => number_format((float)$res['ut_width'], 1, '.', ''),
            'base_width'       => number_format((float)$res['base_width'], 1, '.', ''),
            'total_area_cm2'   => number_format((float)$res['total_area_cm2'], 3, '.', ''),
            'antenna_area_cm2' => number_format((float)$res['antenna_area_cm2'], 3, '.', ''),
            'svg_preview'      => TreadSvgRenderer::renderPreviewChart($res),
            'summary_rows'     => $summaryRows,
        ]);
    }

    if ($ajaxAction === 'generate_tread') {
        $res = TreadEngine::calculate($data);
        $svgSheet = TreadSvgRenderer::renderSpecSheet($res);

        jsonResponse([
            'ok'           => true,
            'errors'       => $res['errors'],
            'sheet_html'   => renderTreadSheetHtml($data, $res, $svgSheet),
            'generated_at' => date('H:i:s'),
        ]);
    }

    jsonResponse(['ok' => false, 'message' => 'Aksi AJAX tidak dikenali.'], 400);
}

$result     = TreadEngine::calculate($data);
$svgSheet   = TreadSvgRenderer::renderSpecSheet($result);
$svgPreview = TreadSvgRenderer::renderPreviewChart($result);
$sheetHtml  = renderTreadSheetHtml($data, $result, $svgSheet);
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Tread Contour Spec Generator — Fleksibel 1–5 Compd (JSON)</title>
<style>
    :root { --header-h: 112px; }
    * { box-sizing: border-box; }
    body { margin: 0; font-family: 'Segoe UI', Arial, sans-serif; background: #f1f5f9; color: #0f172a; font-size: 12.5px; }
    .container { max-width: 100%; margin: 0 auto; padding: 0 12px 32px; }

    /* STICKY HEADER */
    .sticky-header-wrap { position: sticky; top: 0; z-index: 100; background: #f1f5f9; padding: 8px 0; }
    .header-card { background: #fff; border: 1.5px solid #94a3b8; border-radius: 8px; padding: 8px 12px 9px; box-shadow: 0 2px 6px rgba(15, 23, 42, 0.08); }
    .header-top-row { display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 8px; border-bottom: 1px solid #e2e8f0; padding-bottom: 7px; margin-bottom: 7px; }
    .header-brand { display: flex; align-items: center; gap: 10px; flex-wrap: wrap; }
    .header-brand h2 { margin: 0; font-size: 14.5px; color: #0f172a; }
    .header-actions { display: flex; align-items: center; flex-wrap: wrap; gap: 6px; }
    .action-divider { width: 1px; height: 20px; background: #cbd5e1; margin: 0 2px; }
    .meta-inputs { display: flex; flex-wrap: wrap; gap: 10px; align-items: flex-end; }
    .meta-field { width: 165px; }

    label { display: block; font-size: 10.5px; font-weight: 700; color: #475569; margin-bottom: 2px; white-space: nowrap; }
    input, select { width: 100%; padding: 3px 6px; border: 1px solid #cbd5e1; border-radius: 4px; font-size: 12px; height: 26px; background: #fff; color: #0f172a; }
    input:focus, select:focus { outline: none; border-color: #2563eb; box-shadow: 0 0 0 2px rgba(37, 99, 235, 0.16); }
    input[readonly] { background: #f1f5f9; color: #475569; }
    input[type="number"]::-webkit-outer-spin-button,
    input[type="number"]::-webkit-inner-spin-button { -webkit-appearance: none; margin: 0; }
    input[type="number"] { -moz-appearance: textfield; appearance: textfield; }

    /* SECTION CARDS */
    .section-card { background: #fff; border: 1.5px solid #94a3b8; border-radius: 8px; margin-bottom: 12px; box-shadow: 0 1px 3px rgba(0, 0, 0, .05); overflow: hidden; }
    .section-head { display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 8px; padding: 7px 12px; background: #f8fafc; border-bottom: 1px solid #cbd5e1; }
    .section-title-group { display: flex; align-items: center; flex-wrap: wrap; gap: 8px; }
    .section-actions { display: flex; align-items: center; flex-wrap: wrap; gap: 8px; }
    .section-head h3 { margin: 0; font-size: 13.5px; color: #0f172a; }
    .section-body { padding: 10px 12px; }

    .pill-info { font-size: 11px; font-weight: 600; padding: 2px 8px; border-radius: 999px; background: #eff6ff; border: 1px solid #bfdbfe; color: #1d4ed8; }
    .pill-warn { font-size: 11px; font-weight: 600; padding: 2px 8px; border-radius: 999px; background: #fef3c7; border: 1px solid #fcd34d; color: #92400e; }
    .hint { font-size: 11px; color: #64748b; font-weight: normal; }

    /* MODE SWITCHER & PRESET BAR */
    .mode-switch, .preset-bar { display: inline-flex; background: #e2e8f0; padding: 2px; border-radius: 6px; gap: 3px; }
    .mode-btn, .preset-btn { padding: 4px 10px; border: none; border-radius: 4px; font-size: 11.5px; font-weight: 600; cursor: pointer; background: transparent; color: #334155; }
    .mode-btn:not(.active):hover, .preset-btn:not(.active):hover { background: rgba(255, 255, 255, 0.75); color: #0f172a; }
    .mode-btn.active { background: #0f172a; color: #fff; }
    .mode-btn.active.asym-mode, .preset-btn.active { background: #2563eb; color: #fff; }

    /* LAYER TOGGLE BAR */
    .layer-bar { display: flex; flex-wrap: wrap; gap: 8px; align-items: center; padding: 7px 10px; background: #f8fafc; border: 1px solid #cbd5e1; border-radius: 6px; margin-bottom: 10px; }
    .layer-chip { display: inline-flex; align-items: center; gap: 6px; background: #fff; border: 1px solid #cbd5e1; border-radius: 5px; padding: 3px 8px; font-size: 11.5px; }
    .layer-chip input[type="number"] { width: 54px; height: 22px; text-align: center; font-weight: 700; }
    .layer-chip select { width: auto; height: 22px; font-size: 11.5px; padding: 1px 4px; }

    /* TABLES */
    .tbl-scroll { width: 100%; overflow-x: auto; }
    table.form-tbl { width: 100%; border-collapse: collapse; font-size: 0.82rem; }
    table.form-tbl th, table.form-tbl td { border: 1px solid #cbd5e1; padding: 3px 5px; text-align: left; }
    table.form-tbl th { background: #f8fafc; font-size: 11px; color: #334155; white-space: nowrap; padding: 5px 6px; }
    table.form-tbl input, table.form-tbl select { height: 24px; padding: 2px 5px; font-size: 12px; }
    .center { text-align: center !important; }
    .right { text-align: right !important; }

    /* HORIZONTAL MATRIX */
    .h-tbl-wrap { width: 100%; overflow-x: auto; padding-bottom: 2px; }
    table.h-matrix { width: max-content; border-collapse: separate; border-spacing: 0; font-size: 12px; }
    table.h-matrix th, table.h-matrix td { border-right: 1px solid #cbd5e1; border-bottom: 1px solid #cbd5e1; padding: 3px 4px; text-align: center; background: #fff; }
    table.h-matrix thead th { border-top: 1px solid #cbd5e1; background: #f8fafc; color: #334155; font-size: 11px; font-weight: 700; white-space: nowrap; min-width: 62px; }
    table.h-matrix tr th:first-child, table.h-matrix tr td:first-child { border-left: 1px solid #cbd5e1; }
    table.h-matrix .row-lbl {
        position: sticky; left: 0; z-index: 3; background: #f8fafc; text-align: left;
        font-weight: 700; color: #334155; min-width: 118px; padding: 4px 8px;
        white-space: nowrap; box-shadow: 2px 0 3px -1px rgba(15, 23, 42, 0.08);
    }
    table.h-matrix thead th.row-lbl { z-index: 4; background: #f1f5f9; }
    table.h-matrix input.num-sm { width: 54px; height: 24px; padding: 2px 4px; font-size: 12px; text-align: center; border: 1px solid #cbd5e1; border-radius: 3px; }
    table.h-matrix td.static-zero { background: #f1f5f9; color: #64748b; font-weight: 700; }
    table.h-matrix td.auto-cell { background: #eff6ff; color: #1d4ed8; font-size: 11.5px; font-weight: 700; }
    table.h-matrix td.cum-cell { background: #f1f5f9; color: #475569; font-weight: 700; font-size: 11.5px; }
    .th-col-wrap { position: relative; display: flex; align-items: center; justify-content: center; width: 100%; min-height: 18px; }
    .btn-del-xs {
        position: absolute; right: 0; top: 50%; transform: translateY(-50%);
        display: inline-flex; align-items: center; justify-content: center;
        width: 16px; height: 16px; padding: 0; border: none; border-radius: 3px;
        background: #fee2e2; color: #dc2626; font-size: 11px; font-weight: 700;
        cursor: pointer; opacity: 0; pointer-events: none; transition: opacity 0.15s ease;
    }
    table.h-matrix thead th:hover .btn-del-xs { opacity: 1; pointer-events: auto; }
    .btn-del-xs:hover { background: #dc2626; color: #fff; }

    /* SUB-PANEL WING & ANTENA */
    .sub-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(340px, 1fr)); gap: 10px; margin-top: 10px; }
    .sub-box { border: 1px solid #cbd5e1; border-left: 4px solid #059669; border-radius: 6px; padding: 8px 10px; background: #fcfcfd; }
    .sub-box.ant-box { border-left-color: #db2777; }
    .sub-box-head { display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; margin-bottom: 7px; gap: 8px; }
    .sub-fields { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 8px; }
    .sub-disabled { opacity: 0.45; pointer-events: none; }
    .empty-note { padding: 8px 10px; border: 1px dashed #94a3b8; border-radius: 5px; background: #f8fafc; color: #475569; font-size: 11.5px; }

    .wing-seg-list { display: flex; flex-wrap: wrap; gap: 6px; margin-bottom: 8px; align-items: flex-end; }
    .wing-seg-item { background: #fff; border: 1px solid #cbd5e1; border-radius: 5px; padding: 4px 6px; min-width: 78px; position: relative; }
    .wing-seg-item label { font-size: 10px; margin-bottom: 2px; padding-right: 14px; }
    .wing-seg-item input { width: 64px; height: 23px; text-align: center; font-weight: 600; }
    .wing-seg-del { position: absolute; top: 3px; right: 3px; width: 15px; height: 15px; border: none; border-radius: 3px; background: #fee2e2; color: #dc2626; font-size: 10px; font-weight: 700; cursor: pointer; line-height: 1; padding: 0; }
    .wing-seg-del:hover { background: #dc2626; color: #fff; }
    .wing-meta-row { display: grid; grid-template-columns: 1fr 95px; gap: 8px; align-items: end; }

    /* BUTTONS */
    .btn { padding: 5px 11px; border: none; border-radius: 5px; font-size: 12px; font-weight: 600; cursor: pointer; display: inline-block; line-height: 1.3; transition: background-color 0.15s ease; }
    .btn:disabled { opacity: 0.55; cursor: not-allowed; }
    .btn-sm { padding: 4px 9px; font-size: 11.5px; }
    .btn-xs { padding: 2px 7px; font-size: 11px; border-radius: 4px; }
    .btn-primary { background: #2563eb; color: #fff; }
    .btn-primary:hover:not(:disabled) { background: #1d4ed8; }
    .btn-success { background: #059669; color: #fff; }
    .btn-success:hover:not(:disabled) { background: #047857; }
    .btn-dark { background: #334155; color: #fff; }
    .btn-dark:hover:not(:disabled) { background: #0f172a; }
    .btn-outline { background: #fff; border: 1px solid #94a3b8; color: #1e293b; }
    .btn-outline:hover:not(:disabled) { background: #e2e8f0; border-color: #475569; }
    .btn-cancel { background: #fff; border: 1px solid #fca5a5; color: #b91c1c; }
    .btn-cancel:hover:not(:disabled) { background: #fee2e2; border-color: #dc2626; }

    .chk-inline { display: inline-flex; align-items: center; gap: 5px; margin: 0; cursor: pointer; font-size: 12px; font-weight: 700; color: #0f172a; user-select: none; }
    .chk-inline input { width: auto; height: auto; margin: 0; }

    /* LIVE PREVIEW */
    .live-metrics { display: flex; flex-wrap: wrap; gap: 6px; align-items: center; }
    .metric-pill { background: #fff; border: 1px solid #cbd5e1; border-radius: 5px; padding: 2px 9px; font-size: 11.5px; color: #1e293b; }
    .status-badge { display: inline-flex; align-items: center; gap: 6px; padding: 2px 8px; border-radius: 999px; font-size: 11px; font-weight: 600; border: 1px solid #cbd5e1; background: #fff; color: #334155; }
    .status-dot { width: 7px; height: 7px; border-radius: 50%; background: #10b981; }
    .status-badge.syncing .status-dot { background: #f59e0b; }
    .status-badge.has-error .status-dot { background: #ef4444; }

    .preview-grid { display: grid; grid-template-columns: minmax(0, 1fr) 365px; gap: 10px; align-items: start; }
    .live-svg-wrap { border: 1px solid #e2e8f0; border-radius: 6px; padding: 6px; background: #fff; transition: opacity 0.15s ease; }
    .live-svg-wrap.stale { opacity: 0.45; }
    .preview-summary-box { border: 1px solid #cbd5e1; border-radius: 6px; overflow-x: auto; background: #fff; }
    .preview-summary-box table.form-tbl { border: none; }
    .preview-summary-box table.form-tbl th { border-top: none; font-size: 10.5px; }
    .preview-summary-box table.form-tbl td { padding: 5px 6px; font-size: 11.5px; white-space: nowrap; }
    .alert-err { background: #fef2f2; border: 1px solid #ef4444; color: #991b1b; padding: 8px 10px; border-radius: 6px; font-size: 11.5px; margin-bottom: 10px; }

    /* LEMBAR CETAK TREAD */
    .t107-section { width: 100%; scroll-margin-top: calc(var(--header-h) + 8px); }
    .t107-heading { display: flex; align-items: center; gap: 10px; margin-bottom: 8px; }
    .t107-heading h2 { margin: 0; font-size: 14.5px; color: #0f172a; }
    .sheet-wrapper { width: 100%; background: #fff; padding: 18px; border: 1.5px solid #94a3b8; border-radius: 8px; }
    .spec-sheet { width: 100%; border: 1.5px solid #111; font-family: Arial, Helvetica, sans-serif; color: #111; }
    .spec-table { width: 100%; border-collapse: collapse; font-size: 13px; }
    .spec-table th, .spec-table td { border: 1px solid #111; padding: 4px 6px; text-align: center; height: 26px; }
    .spec-table td.left { text-align: left; padding-left: 8px; }
    .spec-table th { font-weight: normal; }
    .tread-contour-box { border-top: 1.5px solid #111; padding: 8px 12px 10px; }
    .tread-die-line { font-size: 13px; margin-bottom: 4px; }
    .tread-contour-svg { width: 100%; overflow-x: auto; }
    .tread-footer-line { display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px; font-size: 13px; padding: 4px 18px 0 80px; }

    /* TOAST */
    .toast-box { position: fixed; right: 16px; bottom: 16px; z-index: 400; padding: 9px 14px; border-radius: 6px; font-size: 12.5px; font-weight: 600; color: #fff; background: #0f172a; box-shadow: 0 6px 18px rgba(15, 23, 42, 0.22); opacity: 0; transform: translateY(10px); pointer-events: none; transition: opacity 0.18s ease, transform 0.18s ease; }
    .toast-box.show { opacity: 1; transform: translateY(0); }
    .toast-box.success { background: #059669; }
    .toast-box.error { background: #dc2626; }

    @media (max-width: 1000px) {
        .sticky-header-wrap { position: static; }
        .preview-grid { grid-template-columns: 1fr; }
    }
    @media print {
        body { background: #fff; }
        .no-print { display: none !important; }
        .container { max-width: 100%; margin: 0; padding: 0; }
        .sheet-wrapper { border: none; padding: 0; border-radius: 0; }
        @page { size: A4 landscape; margin: 10mm; }
    }
</style>
</head>
<body>
<div class="container">

<form id="mainForm" class="no-print" novalidate onsubmit="event.preventDefault(); generateTread(true);">

    <!-- 1. STICKY HEADER -->
    <div id="appStickyHeader" class="sticky-header-wrap">
        <div class="header-card">
            <div class="header-top-row">
                <div class="header-brand">
                    <h2>1. Tread Contour</h2>
                    <div class="mode-switch">
                        <button type="button" id="btnModeSym" class="mode-btn" onclick="setTreadType('symmetric')">Simetris</button>
                        <button type="button" id="btnModeAsym" class="mode-btn asym-mode" onclick="setTreadType('asymmetric')">Asimetris</button>
                    </div>
                    <span id="drawModeBadge" class="pill-info">Gambar: Half (×2)</span>
                </div>
                <div class="header-actions">
                    <button type="button" class="btn btn-outline btn-sm" onclick="loadPreset('sym')" title="Contoh Simetris 3 Compd (TT3337-1)">Contoh Simetris</button>
                    <button type="button" class="btn btn-outline btn-sm" onclick="loadPreset('asym')" title="Contoh Asimetris 3 Compd + Antena (TTA3390-0)">Contoh Asimetris</button>
                    <button type="button" class="btn btn-outline btn-sm" onclick="loadPreset('five')" title="Contoh 5 Compd (TTA9999-0)">Contoh 5 Compd</button>
                    <span class="action-divider"></span>
                    <button type="button" class="btn btn-outline btn-sm" onclick="exportJSON()">Simpan JSON</button>
                    <label class="btn btn-outline btn-sm" style="margin:0;cursor:pointer;">
                        Muat JSON <input type="file" accept=".json" onchange="importJSON(event)" style="display:none;">
                    </label>
                    <span class="action-divider"></span>
                    <button type="button" class="btn btn-cancel btn-sm" onclick="resetForm()">Reset</button>
                    <button type="button" id="btnGenerateTread" class="btn btn-primary btn-sm" onclick="generateTread(true)">Generate Tread</button>
                    <button type="button" class="btn btn-dark btn-sm" onclick="window.print()">Cetak</button>
                </div>
            </div>
            <div class="meta-inputs">
                <div class="meta-field">
                    <label>DIE NO.</label>
                    <input id="m_die_no" placeholder="Contoh: TT3337-1" oninput="syncMeta()">
                </div>
                <div class="meta-field">
                    <label>CODE NO.</label>
                    <input id="m_code_no" placeholder="Contoh: TBE311" oninput="syncHeaderCodeNo()">
                </div>
                <div class="meta-field">
                    <label>SPLICE CEMENT</label>
                    <input id="m_splice_cement" placeholder="Contoh: Z403, 4%" oninput="syncMeta()">
                </div>
                <div class="meta-field">
                    <label>CAP TREAD EXTRUDER</label>
                    <select id="m_cap_extruder" onchange="onExtruderChange()">
                        <option value="200">Cap Tread Ø 200</option>
                        <option value="150">Cap Tread Ø 150</option>
                    </select>
                </div>
            </div>
        </div>
    </div>

    <!-- 2. DAFTAR COMPOUND FLEKSIBEL -->
    <div class="section-card">
        <div class="section-head">
            <div class="section-title-group">
                <h3>2. Daftar Compd (Tread Slab)</h3>
                <span id="compCountBadge" class="pill-info">3 Compd</span>
            </div>
            <div class="section-actions">
                <div class="preset-bar">
                    <button type="button" class="preset-btn" data-sp="3" onclick="applyCompScheme(3)">3 Compd</button>
                    <button type="button" class="preset-btn" data-sp="4" onclick="applyCompScheme(4)">4 Compd (+Base)</button>
                    <button type="button" class="preset-btn" data-sp="5" onclick="applyCompScheme(5)">5 Compd (+Base &amp; Antena)</button>
                </div>
            </div>
        </div>
        <div class="section-body">
            <div class="layer-bar">
                <div class="layer-chip">
                    <label class="chk-inline"><input type="checkbox" id="base_enabled" onchange="syncLayerToggles()"> Base Tread</label>
                    <span class="hint">GA:</span>
                    <input type="number" step="any" min="0" id="base_ga" oninput="onLayerGaChange()">
                </div>
                <div class="layer-chip">
                    <label class="chk-inline"><input type="checkbox" id="ut_enabled" onchange="syncLayerToggles()"> Under Tread</label>
                    <span class="hint">GA:</span>
                    <input type="number" step="any" min="0" id="ut_ga" oninput="onLayerGaChange()">
                </div>
                <div class="layer-chip">
                    <label class="chk-inline"><input type="checkbox" id="wt_enabled" onchange="syncLayerToggles()"> Wing Tip (WT)</label>
                </div>
                <div class="layer-chip">
                    <label class="chk-inline"><input type="checkbox" id="ant_enabled_top" onchange="toggleAntennaFromTop()"> Antena</label>
                    <select id="ant_mode_top" onchange="onAntennaModeTopChange()">
                        <option value="merge_ut">Gabung UT (TXE055)</option>
                        <option value="standalone">Baris Mandiri (Opsi A)</option>
                    </select>
                </div>
            </div>

            <div class="tbl-scroll">
                <table class="form-tbl" style="width:auto;">
                    <thead>
                        <tr>
                            <th style="width:165px;">KOMPONEN</th>
                            <th style="width:115px;">CODE NO.</th>
                            <th style="width:130px;">COMP'D</th>
                            <th style="width:105px;">LENGTH (mm)</th>
                            <th style="width:65px;">NO.</th>
                            <th style="width:95px;">GRAV.</th>
                        </tr>
                    </thead>
                    <tbody id="compTableBody"></tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- 3. PROFIL CROWN, WING TIP, & ANTENA -->
    <div class="section-card">
        <div class="section-head">
            <div class="section-title-group">
                <h3>3. Profil Crown, Wing Tip (WT), &amp; Antena</h3>
                <span id="crownModeHint" class="pill-info">Input Setengah (CL → Bahu Kanan)</span>
            </div>
            <div class="section-actions">
                <button type="button" id="btnMirrorCrown" class="btn btn-outline btn-sm" style="display:none;" onclick="mirrorCrownLeftToRight()">Mirror Kiri → Kanan</button>
                <button type="button" class="btn btn-success btn-sm" onclick="addCrownSegment()">+ Segmen Crown</button>
            </div>
        </div>
        <div class="section-body">
            <div id="crownTableWrap" class="h-tbl-wrap">
                <table class="h-matrix" id="crownTable"></table>
            </div>

            <div class="sub-grid">
                <!-- WING TIP -->
                <div class="sub-box">
                    <div class="sub-box-head">
                        <span style="font-weight:700;color:#0f172a;">Wing Tip (WT) — Lereng Lurus</span>
                        <label id="wingSameWrap" class="chk-inline" style="display:none;font-size:11.5px;">
                            <input type="checkbox" id="wing_same" onchange="onWingSameChange()">
                            Samakan Wing Kiri &amp; Kanan
                        </label>
                    </div>
                    <div id="wingPanelsContainer"></div>
                </div>

                <!-- ANTENA -->
                <div class="sub-box ant-box">
                    <div class="sub-box-head">
                        <label class="chk-inline">
                            <input type="checkbox" id="ant_enabled" onchange="syncAntennaUI()">
                            Pakai Antena (Conductive Strip)
                        </label>
                        <span class="hint">CL → garis terdekat (+ Kanan, − Kiri, 0 Tengah)</span>
                    </div>
                    <div id="antFields">
                        <div class="sub-fields">
                            <div><label>Offset CL (mm)</label><input type="number" step="any" id="ant_offset_cl" oninput="syncAntennaValues()"></div>
                            <div><label>Lebar (mm)</label><input type="number" step="any" min="0.1" id="ant_width" oninput="syncAntennaValues()"></div>
                            <div>
                                <label>Mode Antena</label>
                                <select id="ant_mode" onchange="onAntennaModeChange()">
                                    <option value="merge_ut">Gabung ke UT (TXE055)</option>
                                    <option value="standalone">Baris Mandiri (Opsi A)</option>
                                </select>
                            </div>
                        </div>
                        <div id="antFormulaWrap" style="margin-top:8px;display:flex;align-items:center;gap:8px;">
                            <label style="margin:0;">Rumus Luas (Gabung UT):</label>
                            <select id="ant_area_mode" style="width:140px;height:24px;" onchange="syncAntennaValues()">
                                <option value="tot_ga">W × TOT GA</option>
                                <option value="cap_ga">W × CAP GA</option>
                            </select>
                        </div>
                        <div id="antOptionANote" class="hint" style="margin-top:7px;display:none;">
                            Opsi A aktif: Antena menembus dari lantai dasar (Y=0) sampai TOT GA; luas Cap, Base, &amp; UT yang dilewati otomatis dikurangi.
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- 4. PRATINJAU KONTUR TREAD -->
    <div class="section-card">
        <div class="section-head">
            <div class="section-title-group">
                <h3>4. Pratinjau Kontur Tread</h3>
                <div class="live-metrics">
                    <div class="metric-pill">Total W: <strong id="liveTotalWidth"><?= number_format((float)$result['total_width'], 1, '.', '') ?></strong> mm</div>
                    <div class="metric-pill">Crown W: <strong id="liveCrownWidth"><?= number_format((float)$result['crown_width'], 1, '.', '') ?></strong> mm</div>
                    <div class="metric-pill" id="liveBasePill" style="<?= ((float)$result['base_width'] <= 0) ? 'display:none;' : '' ?>">
                        Base W: <strong id="liveBaseWidth"><?= number_format((float)$result['base_width'], 1, '.', '') ?></strong> mm
                    </div>
                    <div class="metric-pill" id="liveUtPill" style="<?= ((float)$result['ut_width'] <= 0) ? 'display:none;' : '' ?>">
                        UT W: <strong id="liveUtWidth"><?= number_format((float)$result['ut_width'], 1, '.', '') ?></strong> mm
                    </div>
                    <div class="metric-pill">Total Area: <strong id="liveTotalArea"><?= number_format((float)$result['total_area_cm2'], 3, '.', '') ?></strong> cm&sup2;</div>
                    <div class="metric-pill" id="liveAntPill" style="<?= ((float)$result['antenna_area_cm2'] <= 0) ? 'display:none;' : '' ?>">
                        Antena: <strong id="liveAntArea"><?= number_format((float)$result['antenna_area_cm2'], 3, '.', '') ?></strong> cm&sup2; <span id="liveAntModeTag" class="hint"></span>
                    </div>
                </div>
            </div>
            <span id="liveStatusBadge" class="status-badge">
                <span class="status-dot"></span>
                <span id="liveStatusText">Live Sync</span>
            </span>
        </div>
        <div class="section-body">
            <div id="liveErrorBox" class="alert-err" style="<?= empty($result['errors']) ? 'display:none;' : '' ?>">
                <strong>Periksa kembali input Anda:</strong>
                <ul id="liveErrorList" style="margin:4px 0 0;padding-left:18px;">
                    <?php foreach ($result['errors'] as $err): ?>
                        <li><?= h($err) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>

            <div class="preview-grid">
                <div id="livePreviewWrap" class="live-svg-wrap">
                    <div id="livePreviewSvg"><?= $svgPreview ?></div>
                </div>
                <div class="preview-summary-box">
                    <table class="form-tbl">
                        <thead>
                            <tr>
                                <th>Komponen</th>
                                <th class="right">WIDTH</th>
                                <th class="right">Area</th>
                                <th class="right">Vol</th>
                                <th class="right">Wt</th>
                            </tr>
                        </thead>
                        <tbody id="liveSummaryBody">
                            <?php foreach ($result['table_rows'] as $row): ?>
                            <tr>
                                <td><strong><?= h($row['name']) ?></strong></td>
                                <td class="right"><?= number_format((float)$row['width_mm'], 1, '.', '') ?></td>
                                <td class="right"><?= number_format((float)$row['sec_area_cm2'], 3, '.', '') ?></td>
                                <td class="right"><?= number_format((float)$row['volume_cc'], 3, '.', '') ?></td>
                                <td class="right"><?= number_format((float)$row['weight_kg'], 3, '.', '') ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

</form>

<!-- 5. HASIL GENERATE LEMBAR CETAK -->
<div id="t107OutputSection" class="t107-section">
    <div class="t107-heading no-print">
        <h2>5. Generate Tread</h2>
    </div>
    <div id="t107OutputContainer" class="sheet-wrapper">
        <?= $sheetHtml ?>
    </div>
</div>

</div>
<div id="toastBox" class="toast-box no-print"></div>

<script>
const PRESET_SYM  = <?= json_encode(getSymmetricPreset(), JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
const PRESET_ASYM = <?= json_encode(getAsymmetricPreset(), JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
const PRESET_FIVE = <?= json_encode(getFiveCompPreset(), JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;

let state = JSON.parse(JSON.stringify(PRESET_SYM));
let liveTimer = null;
let liveAbortCtrl = null;
let toastTimer = null;

function fmtNum(val) {
    return Number((parseFloat(val) || 0).toFixed(2));
}

function showToast(msg, type = 'info') {
    const box = document.getElementById('toastBox');
    box.textContent = msg;
    box.className = 'toast-box no-print show' + (type === 'success' ? ' success' : (type === 'error' ? ' error' : ''));
    clearTimeout(toastTimer);
    toastTimer = setTimeout(() => box.classList.remove('show'), 2600);
}

function el(tag, attrs = {}, text = null) {
    const node = document.createElement(tag);
    Object.entries(attrs).forEach(([k, v]) => {
        if (k === 'class') node.className = v;
        else if (k === 'style') node.style.cssText = v;
        else if (k.startsWith('on') && typeof v === 'function') node.addEventListener(k.slice(2), v);
        else if (v !== false && v !== null && v !== undefined) node.setAttribute(k, v);
    });
    if (text !== null) node.textContent = text;
    return node;
}

function makeNumInput(val, attrs = {}, onChange = null) {
    const inp = el('input', Object.assign({ type: 'number', step: 'any', class: 'num-sm' }, attrs));
    inp.value = val;
    inp.addEventListener('focus', () => inp.select());
    if (onChange) inp.addEventListener('input', () => onChange(parseFloat(inp.value) || 0));
    return inp;
}

async function postAjax(action, signal = undefined) {
    const fd = new FormData();
    fd.append('ajax_action', action);
    fd.append('payload_json', JSON.stringify(state));
    const resp = await fetch(window.location.href, { method: 'POST', body: fd, signal });
    const data = await resp.json();
    if (!resp.ok || data.ok === false) throw new Error(data.message || ('HTTP ' + resp.status));
    return data;
}

function setLiveStatus(mode, text) {
    const badge = document.getElementById('liveStatusBadge');
    badge.classList.remove('syncing', 'has-error');
    if (mode === 'syncing') badge.classList.add('syncing');
    if (mode === 'error') badge.classList.add('has-error');
    document.getElementById('liveStatusText').textContent = text;
}

function scheduleLivePreview(delay = 180) {
    setLiveStatus('syncing', 'Menghitung...');
    clearTimeout(liveTimer);
    liveTimer = setTimeout(fetchLivePreview, delay);
}

async function fetchLivePreview() {
    if (liveAbortCtrl) liveAbortCtrl.abort();
    liveAbortCtrl = new AbortController();

    try {
        const res = await postAjax('live_preview', liveAbortCtrl.signal);
        document.getElementById('liveTotalWidth').textContent = res.total_width;
        document.getElementById('liveCrownWidth').textContent = res.crown_width;
        document.getElementById('liveTotalArea').textContent = res.total_area_cm2;

        const basePill = document.getElementById('liveBasePill');
        if (parseFloat(res.base_width) > 0) {
            basePill.style.display = 'inline-block';
            document.getElementById('liveBaseWidth').textContent = res.base_width;
        } else {
            basePill.style.display = 'none';
        }

        const utPill = document.getElementById('liveUtPill');
        if (parseFloat(res.ut_width) > 0) {
            utPill.style.display = 'inline-block';
            document.getElementById('liveUtWidth').textContent = res.ut_width;
        } else {
            utPill.style.display = 'none';
        }

        const antPill = document.getElementById('liveAntPill');
        if (parseFloat(res.antenna_area_cm2) > 0) {
            antPill.style.display = 'inline-block';
            document.getElementById('liveAntArea').textContent = res.antenna_area_cm2;
            document.getElementById('liveAntModeTag').textContent = (res.antenna_mode === 'standalone') ? '(Mandiri)' : '(→ UT)';
        } else {
            antPill.style.display = 'none';
        }

        const errBox = document.getElementById('liveErrorBox');
        const errList = document.getElementById('liveErrorList');
        const svgWrap = document.getElementById('livePreviewWrap');
        const svgEl = document.getElementById('livePreviewSvg');

        if (Array.isArray(res.errors) && res.errors.length > 0) {
            errBox.style.display = 'block';
            errList.innerHTML = '';
            res.errors.forEach(msg => errList.appendChild(el('li', {}, msg)));
            svgWrap.classList.add('stale');
            setLiveStatus('error', 'Periksa Input');
        } else {
            errBox.style.display = 'none';
            svgWrap.classList.remove('stale');
            if (res.svg_preview) svgEl.innerHTML = res.svg_preview;
            setLiveStatus('ok', 'Live Sync');
        }

        const tbody = document.getElementById('liveSummaryBody');
        tbody.innerHTML = '';
        (res.summary_rows || []).forEach(r => {
            const tr = el('tr');
            const tdName = el('td');
            tdName.appendChild(el('strong', {}, r.name));
            tr.appendChild(tdName);
            tr.appendChild(el('td', { class: 'right' }, r.width_mm));
            tr.appendChild(el('td', { class: 'right' }, r.sec_area_cm2));
            tr.appendChild(el('td', { class: 'right' }, r.volume_cc));
            tr.appendChild(el('td', { class: 'right' }, r.weight_kg));
            tbody.appendChild(tr);
        });
    } catch (err) {
        if (err.name !== 'AbortError') setLiveStatus('error', 'Gagal Sync');
    }
}

async function generateTread(scrollToResult = true) {
    const btn = document.getElementById('btnGenerateTread');
    const oldText = btn.textContent;
    btn.disabled = true;
    btn.textContent = 'Generating...';
    try {
        const res = await postAjax('generate_tread');
        document.getElementById('t107OutputContainer').innerHTML = res.sheet_html;
        if (Array.isArray(res.errors) && res.errors.length > 0) {
            await fetchLivePreview();
            showToast('Periksa peringatan input terlebih dahulu.', 'error');
        } else if (scrollToResult) {
            showToast('Lembar Tread berhasil diperbarui (' + res.generated_at + ').', 'success');
            document.getElementById('t107OutputSection').scrollIntoView({ behavior: 'smooth', block: 'start' });
        }
    } catch (err) {
        showToast('Gagal generate: ' + err.message, 'error');
    } finally {
        btn.disabled = false;
        btn.textContent = oldText;
    }
}

/* --- INTERAKSI HEADER & SKEMA COMPOUND --- */

function syncMeta() {
    state.meta.die_no        = document.getElementById('m_die_no').value.trim();
    state.meta.code_no       = document.getElementById('m_code_no').value.trim();
    state.meta.splice_cement = document.getElementById('m_splice_cement').value.trim();
    state.meta.cap_extruder  = document.getElementById('m_cap_extruder').value;
}

function onExtruderChange() {
    syncMeta();
    renderCompTable();
    scheduleLivePreview(50);
}

function syncHeaderCodeNo() {
    const code = document.getElementById('m_code_no').value.trim();
    state.meta.code_no = code;
    ['ant', 'base', 'cap', 'ut', 'wt'].forEach(k => { state.compounds[k].code_no = code; });
    document.querySelectorAll('#compTableBody input[data-field="code_no"]').forEach(inp => { inp.value = code; });
    scheduleLivePreview();
}

function setTreadType(type) {
    const next = (type === 'asymmetric') ? 'asymmetric' : 'symmetric';
    if (state.tread_type === next) return;

    if (state.tread_type === 'symmetric' && next === 'asymmetric') {
        const halfSegs = [...state.crown_segments];
        const halfGas  = [...state.crown_cap_gas];
        state.crown_segments = [...halfSegs.slice().reverse(), ...halfSegs];
        state.crown_cap_gas  = [...halfGas.slice(1).reverse(), ...halfGas];
        state.wing_left      = JSON.parse(JSON.stringify(state.wing_right));
        state.wing_same      = 1;
    } else if (state.tread_type === 'asymmetric' && next === 'symmetric') {
        const mid = Math.floor(state.crown_segments.length / 2);
        if (mid >= 1) {
            state.crown_segments = state.crown_segments.slice(mid);
            state.crown_cap_gas  = state.crown_cap_gas.slice(mid);
        }
        state.wing_same = 1;
        showToast('Berpindah ke Simetris: bagian kanan Crown dijadikan input setengah penampang.');
    }

    state.tread_type = next;
    renderAll();
    scheduleLivePreview(50);
}

function loadPreset(which) {
    if (which === 'asym') state = JSON.parse(JSON.stringify(PRESET_ASYM));
    else if (which === 'five') state = JSON.parse(JSON.stringify(PRESET_FIVE));
    else state = JSON.parse(JSON.stringify(PRESET_SYM));

    renderAll();
    fetchLivePreview();
    generateTread(false);
    const labels = {
        sym:  'Contoh Simetris (TT3337-1) dimuat.',
        asym: 'Contoh Asimetris + Antena (TTA3390-0) dimuat.',
        five: 'Contoh 5 Compound (TTA9999-0) dimuat.',
    };
    showToast(labels[which] || 'Contoh dimuat.', 'success');
}

function resetForm() {
    if (!confirm('Reset seluruh input ke contoh awal Simetris?')) return;
    loadPreset('sym');
}

function applyCompScheme(count) {
    const refLen = state.compounds.cap.length || 2000;
    ['ant', 'base', 'ut', 'wt'].forEach(k => {
        if (!state.compounds[k].length) state.compounds[k].length = refLen;
    });

    state.ut_enabled = 1;
    state.wt_enabled = 1;
    if (state.ut_ga <= 0) state.ut_ga = 1.0;

    if (count === 3) {
        state.base_enabled = 0;
        if (state.antenna.mode === 'standalone') state.antenna.mode = 'merge_ut';
    } else if (count === 4) {
        state.base_enabled = 1;
        if (state.base_ga <= 0) state.base_ga = 1.5;
        if (state.antenna.mode === 'standalone') state.antenna.mode = 'merge_ut';
    } else if (count === 5) {
        state.base_enabled = 1;
        if (state.base_ga <= 0) state.base_ga = 1.5;
        state.antenna.enabled = 1;
        state.antenna.mode = 'standalone';
    }

    renderAll();
    scheduleLivePreview(50);
}

function syncLayerToggles() {
    state.base_enabled = document.getElementById('base_enabled').checked ? 1 : 0;
    state.ut_enabled   = document.getElementById('ut_enabled').checked ? 1 : 0;
    state.wt_enabled   = document.getElementById('wt_enabled').checked ? 1 : 0;

    if (state.base_enabled && state.base_ga <= 0) state.base_ga = 1.5;
    if (state.ut_enabled && state.ut_ga <= 0) state.ut_ga = 1.0;

    if (!state.ut_enabled && state.antenna.enabled && state.antenna.mode === 'merge_ut') {
        state.antenna.mode = 'standalone';
    }

    renderAll();
    scheduleLivePreview(60);
}

function onLayerGaChange() {
    state.base_ga = Math.max(0, parseFloat(document.getElementById('base_ga').value) || 0);
    state.ut_ga   = Math.max(0, parseFloat(document.getElementById('ut_ga').value) || 0);
    updateCrownDerived();
    scheduleLivePreview();
}

function toggleAntennaFromTop() {
    state.antenna.enabled = document.getElementById('ant_enabled_top').checked ? 1 : 0;
    renderAll();
    scheduleLivePreview(60);
}

function onAntennaModeTopChange() {
    state.antenna.mode = document.getElementById('ant_mode_top').value;
    if (state.antenna.mode === 'standalone') state.antenna.enabled = 1;
    renderAll();
    scheduleLivePreview(60);
}

function syncAntennaUI() {
    state.antenna.enabled = document.getElementById('ant_enabled').checked ? 1 : 0;
    renderAll();
    scheduleLivePreview(60);
}

function onAntennaModeChange() {
    state.antenna.mode = document.getElementById('ant_mode').value;
    renderAll();
    scheduleLivePreview(60);
}

function syncAntennaValues() {
    state.antenna.offset_cl = parseFloat(document.getElementById('ant_offset_cl').value) || 0;
    state.antenna.width     = Math.max(0, parseFloat(document.getElementById('ant_width').value) || 0);
    state.antenna.area_mode = document.getElementById('ant_area_mode').value;
    scheduleLivePreview();
}

/* --- RENDER DAFTAR COMPOUND --- */

function getActiveCompDefs() {
    const defs = [];
    if (state.antenna.enabled && state.antenna.mode === 'standalone') {
        defs.push({ key: 'ant', label: 'Antena' });
    }
    if (state.base_enabled) {
        defs.push({ key: 'base', label: 'Base Tread' });
    }
    defs.push({ key: 'cap', label: 'Cap Tread Ø ' + (state.meta.cap_extruder || '200') });
    if (state.ut_enabled) {
        defs.push({ key: 'ut', label: 'Under Tread' });
    }
    if (state.wt_enabled) {
        defs.push({ key: 'wt', label: 'WT (Wing Tread)' });
    }
    return defs;
}

function renderCompTable() {
    const tbody = document.getElementById('compTableBody');
    tbody.innerHTML = '';

    const defs = getActiveCompDefs();
    document.getElementById('compCountBadge').textContent = defs.length + ' Compd';

    let activePreset = 0;
    if (defs.length === 3 && state.ut_enabled && state.wt_enabled && !state.base_enabled) activePreset = 3;
    else if (defs.length === 4 && state.base_enabled && state.ut_enabled && state.wt_enabled) activePreset = 4;
    else if (defs.length === 5) activePreset = 5;
    document.querySelectorAll('.preset-btn').forEach(b => {
        b.classList.toggle('active', parseInt(b.getAttribute('data-sp'), 10) === activePreset);
    });

    defs.forEach(d => {
        const c = state.compounds[d.key];
        const tr = el('tr');
        tr.appendChild(el('td', { style: 'font-weight:700;background:#f8fafc;' }, d.label));

        [
            ['code_no', 'text', true],
            ['compd',   'text', false],
            ['length',  'number', false],
            ['no',      'number', false],
            ['grav',    'number', false],
        ].forEach(([field, type, isRo]) => {
            const td = el('td');
            const inp = el('input', {
                type,
                step: type === 'number' ? 'any' : null,
                'data-field': field,
                readonly: isRo,
                tabindex: isRo ? '-1' : null,
            });
            inp.value = c[field] ?? '';
            inp.addEventListener('input', () => {
                c[field] = (type === 'number') ? (parseFloat(inp.value) || 0) : inp.value;
                if (d.key === 'cap' && field === 'length') {
                    ['ant', 'base', 'ut', 'wt'].forEach(k => { state.compounds[k].length = c.length; });
                    document.querySelectorAll('#compTableBody input[data-field="length"]').forEach(elLen => {
                        if (elLen !== inp) elLen.value = c.length;
                    });
                }
                scheduleLivePreview();
            });
            td.appendChild(inp);
            tr.appendChild(td);
        });
        tbody.appendChild(tr);
    });
}

/* --- RENDER MATRIKS CROWN --- */

function renderCrownTable(focusLast = false) {
    const tbl = document.getElementById('crownTable');
    tbl.innerHTML = '';

    const isSym = (state.tread_type === 'symmetric');
    const nPts  = state.crown_cap_gas.length;

    const thead = el('thead');
    const trH = el('tr');
    trH.appendChild(el('th', { class: 'row-lbl' }, 'Titik Crown'));

    state.crown_cap_gas.forEach((_, i) => {
        const th = el('th');
        const wrap = el('div', { class: 'th-col-wrap' });
        let lbl = '#' + i;
        if (i === 0) lbl = isSym ? '#0 (CL)' : '#0 (Bahu L)';
        else if (i === nPts - 1) lbl = '#' + i + ' (Bahu R)';
        wrap.appendChild(el('span', {}, lbl));

        if (i > 0) {
            wrap.appendChild(el('button', {
                type: 'button', class: 'btn-del-xs', tabindex: '-1', title: 'Hapus segmen #' + i,
                onclick: () => {
                    if (state.crown_cap_gas.length <= 2) return showToast('Minimal 1 segmen Crown (2 titik).', 'error');
                    state.crown_cap_gas.splice(i, 1);
                    state.crown_segments.splice(i - 1, 1);
                    renderCrownTable();
                    scheduleLivePreview(80);
                }
            }, '×'));
        }
        th.appendChild(wrap);
        trH.appendChild(th);
    });
    thead.appendChild(trH);
    tbl.appendChild(thead);

    const tbody = el('tbody');

    const trW = el('tr');
    trW.appendChild(el('td', { class: 'row-lbl' }, 'Lebar Segmen (mm)'));
    let lastWInp = null;
    state.crown_cap_gas.forEach((_, i) => {
        if (i === 0) {
            trW.appendChild(el('td', { class: 'static-zero' }, '0'));
        } else {
            const td = el('td');
            const inp = makeNumInput(state.crown_segments[i - 1] ?? 10, { min: '0.1' }, (val) => {
                state.crown_segments[i - 1] = val;
                updateCrownDerived();
                scheduleLivePreview();
            });
            lastWInp = inp;
            td.appendChild(inp);
            trW.appendChild(td);
        }
    });
    tbody.appendChild(trW);

    const trCap = el('tr');
    trCap.appendChild(el('td', { class: 'row-lbl' }, 'CAP GA (mm)'));
    state.crown_cap_gas.forEach((ga, i) => {
        const td = el('td');
        const inp = makeNumInput(ga, { min: '0' }, (val) => {
            state.crown_cap_gas[i] = val;
            updateCrownDerived();
            scheduleLivePreview();
        });
        td.appendChild(inp);
        trCap.appendChild(td);
    });
    tbody.appendChild(trCap);

    const trTot = el('tr', { id: 'crownTotRow' });
    trTot.appendChild(el('td', { class: 'row-lbl' }, 'TOTAL GA (auto)'));
    state.crown_cap_gas.forEach(() => trTot.appendChild(el('td', { class: 'auto-cell' }, '0')));
    tbody.appendChild(trTot);

    const trX = el('tr', { id: 'crownCumRow' });
    trX.appendChild(el('td', { class: 'row-lbl' }, 'X Crown (mm)'));
    state.crown_cap_gas.forEach(() => trX.appendChild(el('td', { class: 'cum-cell' }, '0')));
    tbody.appendChild(trX);

    tbl.appendChild(tbody);
    updateCrownDerived();

    if (focusLast && lastWInp) {
        const wrap = document.getElementById('crownTableWrap');
        wrap.scrollLeft = wrap.scrollWidth;
        lastWInp.focus();
    }
}

function updateCrownDerived() {
    const extraGa = (state.ut_enabled ? (parseFloat(state.ut_ga) || 0) : 0)
                  + (state.base_enabled ? (parseFloat(state.base_ga) || 0) : 0);
    const totCells = document.querySelectorAll('#crownTotRow .auto-cell');
    const cumCells = document.querySelectorAll('#crownCumRow .cum-cell');
    let cum = 0;

    state.crown_cap_gas.forEach((cg, i) => {
        if (i > 0) cum += (parseFloat(state.crown_segments[i - 1]) || 0);
        if (totCells[i]) totCells[i].textContent = ((parseFloat(cg) || 0) + extraGa).toFixed(1);
        if (cumCells[i]) cumCells[i].textContent = fmtNum(cum);
    });
}

function addCrownSegment() {
    const lastGa = state.crown_cap_gas[state.crown_cap_gas.length - 1] ?? 5.5;
    state.crown_segments.push(10);
    state.crown_cap_gas.push(lastGa);
    renderCrownTable(true);
    scheduleLivePreview(80);
}

function mirrorCrownLeftToRight() {
    const halfCount = Math.floor(state.crown_segments.length / 2);
    if (halfCount < 1) return showToast('Tambahkan minimal 2 segmen untuk mirror.', 'error');

    const leftSegs = state.crown_segments.slice(0, halfCount);
    const leftGas  = state.crown_cap_gas.slice(0, halfCount + 1);

    state.crown_segments = [...leftSegs, ...leftSegs.slice().reverse()];
    state.crown_cap_gas  = [...leftGas, ...leftGas.slice(0, -1).reverse()];
    if (!state.wing_same) {
        state.wing_right = JSON.parse(JSON.stringify(state.wing_left));
    }

    renderAll();
    scheduleLivePreview(60);
    showToast('Sisi kiri Crown berhasil dicerminkan ke kanan.', 'success');
}

/* --- RENDER PANEL WING TIP FLEKSIBEL --- */

function onWingSameChange() {
    state.wing_same = document.getElementById('wing_same').checked ? 1 : 0;
    if (!state.wing_same) {
        state.wing_left = JSON.parse(JSON.stringify(state.wing_right));
    }
    renderWingPanels();
    scheduleLivePreview(60);
}

function buildSingleWingPanel(sideKey, titleText) {
    const w = state[sideKey];
    if (!Array.isArray(w.segments) || w.segments.length === 0) {
        w.segments = [8, 8];
        w.ut_stop_seg = 1;
    }

    const card = el('div', { style: 'border:1px solid #e2e8f0;border-radius:5px;padding:7px 8px;background:#fff;margin-bottom:8px;' });

    const head = el('div', { style: 'display:flex;justify-content:space-between;align-items:center;gap:6px;margin-bottom:6px;flex-wrap:wrap;' });
    const leftH = el('div', { style: 'display:flex;align-items:center;gap:6px;flex-wrap:wrap;' });
    leftH.appendChild(el('strong', { style: 'font-size:11.5px;color:#0f172a;' }, titleText));

    const summarySpan = el('span', { class: 'hint' });
    const updateSummary = () => {
        let inW = 0, outW = 0;
        w.segments.forEach((v, idx) => {
            const fv = parseFloat(v) || 0;
            if (idx < w.ut_stop_seg) inW += fv; else outW += fv;
        });
        summarySpan.textContent = `(Dalam/UT: ${fmtNum(inW)} | Luar/WT: ${fmtNum(outW)} | Total: ${fmtNum(inW + outW)} mm)`;
    };
    updateSummary();
    leftH.appendChild(summarySpan);
    head.appendChild(leftH);

    head.appendChild(el('button', {
        type: 'button', class: 'btn btn-success btn-xs',
        onclick: () => {
            w.segments.push(5);
            renderWingPanels();
            scheduleLivePreview(60);
        }
    }, '+ Segmen WT'));
    card.appendChild(head);

    const segList = el('div', { class: 'wing-seg-list' });
    const nSeg = w.segments.length;
    w.segments.forEach((sv, idx) => {
        const item = el('div', { class: 'wing-seg-item' });
        let segLbl = 'Seg #' + (idx + 1);
        if (nSeg === 1) segLbl = 'Seg #1 (Full)';
        else if (idx === 0) segLbl = 'Seg #1 (Bahu)';
        else if (idx === nSeg - 1) segLbl = 'Seg #' + (idx + 1) + ' (Ujung)';
        item.appendChild(el('label', {}, segLbl));

        if (nSeg > 1) {
            item.appendChild(el('button', {
                type: 'button', class: 'wing-seg-del', tabindex: '-1', title: 'Hapus segmen ini',
                onclick: () => {
                    w.segments.splice(idx, 1);
                    if (w.ut_stop_seg > w.segments.length) w.ut_stop_seg = w.segments.length;
                    renderWingPanels();
                    scheduleLivePreview(60);
                }
            }, '×'));
        }

        const inp = el('input', { type: 'number', step: 'any', min: '0.1' });
        inp.value = sv;
        inp.addEventListener('focus', () => inp.select());
        inp.addEventListener('input', () => {
            w.segments[idx] = Math.max(0, parseFloat(inp.value) || 0);
            updateSummary();
            updateWingStopOptions(selStop, w);
            scheduleLivePreview();
        });
        item.appendChild(inp);
        segList.appendChild(item);
    });
    card.appendChild(segList);

    const metaRow = el('div', { class: 'wing-meta-row' });

    const stopDiv = el('div');
    stopDiv.appendChild(el('label', {}, 'Batas Garis Dalam WT (Akhir Under Tread)'));
    const selStop = el('select');
    updateWingStopOptions(selStop, w);
    selStop.addEventListener('change', () => {
        w.ut_stop_seg = parseInt(selStop.value, 10) || 0;
        updateSummary();
        scheduleLivePreview(50);
    });
    stopDiv.appendChild(selStop);
    metaRow.appendChild(stopDiv);

    const tipDiv = el('div');
    tipDiv.appendChild(el('label', {}, 'WT GA Ujung'));
    const inpTip = el('input', { type: 'number', step: 'any', min: '0' });
    inpTip.value = w.tip_ga ?? 0.5;
    inpTip.addEventListener('focus', () => inpTip.select());
    inpTip.addEventListener('input', () => {
        w.tip_ga = Math.max(0, parseFloat(inpTip.value) || 0);
        scheduleLivePreview();
    });
    tipDiv.appendChild(inpTip);
    metaRow.appendChild(tipDiv);

    card.appendChild(metaRow);
    return card;
}

function updateWingStopOptions(sel, w) {
    sel.innerHTML = '';
    let cum = 0;
    const o0 = el('option', { value: '0' }, 'Di Bahu Crown (0 mm — seluruh wing = WT)');
    if (w.ut_stop_seg === 0) o0.selected = true;
    sel.appendChild(o0);

    w.segments.forEach((v, idx) => {
        cum += (parseFloat(v) || 0);
        const opt = el('option', { value: String(idx + 1) }, `Setelah Seg #${idx + 1} (${fmtNum(cum)} mm dari Bahu)`);
        if (w.ut_stop_seg === idx + 1) opt.selected = true;
        sel.appendChild(opt);
    });
}

function renderWingPanels() {
    const wrap = document.getElementById('wingPanelsContainer');
    wrap.innerHTML = '';

    const isSym = (state.tread_type === 'symmetric');
    const sameWrap = document.getElementById('wingSameWrap');
    sameWrap.style.display = (!isSym && state.wt_enabled) ? 'inline-flex' : 'none';
    document.getElementById('wing_same').checked = Boolean(state.wing_same);

    if (!state.wt_enabled) {
        wrap.appendChild(el('div', { class: 'empty-note' },
            'Mode Tanpa Wing Tip (WT) aktif — profil kontur langsung berakhir di Bahu Crown. Centang "Wing Tip (WT)" di Bagian 2 untuk menambahkan sayap.'));
        return;
    }

    if (isSym || state.wing_same) {
        const lbl = isSym ? 'Wing Tip (Otomatis Simetris Kiri & Kanan)' : 'Wing Tip (Sama Kiri & Kanan)';
        wrap.appendChild(buildSingleWingPanel('wing_right', lbl));
    } else {
        wrap.appendChild(buildSingleWingPanel('wing_left', 'Wing Tip Kiri (Bahu Kiri → Ujung Kiri)'));
        wrap.appendChild(buildSingleWingPanel('wing_right', 'Wing Tip Kanan (Bahu Kanan → Ujung Kanan)'));
    }
}

/* --- RENDER KESELURUHAN --- */

function renderAll() {
    const isSym = (state.tread_type === 'symmetric');
    const antEn = Boolean(state.antenna.enabled);

    document.getElementById('btnModeSym').classList.toggle('active', isSym);
    document.getElementById('btnModeAsym').classList.toggle('active', !isSym);
    document.getElementById('btnMirrorCrown').style.display = isSym ? 'none' : 'inline-block';

    const drawBadge = document.getElementById('drawModeBadge');
    if (isSym && !antEn) {
        drawBadge.className = 'pill-info';
        drawBadge.textContent = 'Gambar: Half (×2)';
    } else if (isSym && antEn) {
        drawBadge.className = 'pill-warn';
        drawBadge.textContent = 'Input Half → Gambar Auto-Full (Antena)';
    } else {
        drawBadge.className = 'pill-info';
        drawBadge.textContent = 'Gambar: Full';
    }

    document.getElementById('crownModeHint').textContent = isSym
        ? 'Input Setengah (CL → Bahu Kanan)'
        : 'Input Penuh (Bahu Kiri → Bahu Kanan)';

    document.getElementById('m_die_no').value        = state.meta.die_no ?? '';
    document.getElementById('m_code_no').value       = state.meta.code_no ?? '';
    document.getElementById('m_splice_cement').value = state.meta.splice_cement ?? '';
    document.getElementById('m_cap_extruder').value  = state.meta.cap_extruder ?? '200';

    document.getElementById('base_enabled').checked = Boolean(state.base_enabled);
    document.getElementById('base_ga').value        = state.base_ga ?? 1.5;
    document.getElementById('base_ga').disabled     = !state.base_enabled;

    document.getElementById('ut_enabled').checked   = Boolean(state.ut_enabled);
    document.getElementById('ut_ga').value          = state.ut_ga ?? 1.0;
    document.getElementById('ut_ga').disabled       = !state.ut_enabled;

    document.getElementById('wt_enabled').checked   = Boolean(state.wt_enabled);

    document.getElementById('ant_enabled_top').checked = antEn;
    document.getElementById('ant_mode_top').value      = state.antenna.mode ?? 'merge_ut';
    document.getElementById('ant_mode_top').disabled   = !antEn;

    document.getElementById('ant_enabled').checked  = antEn;
    document.getElementById('ant_offset_cl').value  = state.antenna.offset_cl ?? 0;
    document.getElementById('ant_width').value      = state.antenna.width ?? 2;
    document.getElementById('ant_mode').value       = state.antenna.mode ?? 'merge_ut';
    document.getElementById('ant_area_mode').value  = state.antenna.area_mode ?? 'tot_ga';

    document.getElementById('antFields').classList.toggle('sub-disabled', !antEn);
    const isStandalone = (state.antenna.mode === 'standalone');
    document.getElementById('antFormulaWrap').style.display = isStandalone ? 'none' : 'flex';
    document.getElementById('antOptionANote').style.display = isStandalone ? 'block' : 'none';

    renderCompTable();
    renderCrownTable();
    renderWingPanels();
}

/* --- SIMPAN & MUAT JSON --- */

function exportJSON() {
    syncMeta();
    const blob = new Blob([JSON.stringify(state, null, 2)], { type: 'application/json' });
    const url = URL.createObjectURL(blob);
    const a = document.createElement('a');
    const base = (state.meta.die_no || state.meta.code_no || 'tread-spec').replace(/[^a-zA-Z0-9_-]+/g, '_');
    a.href = url;
    a.download = base + '.json';
    a.click();
    setTimeout(() => URL.revokeObjectURL(url), 1000);
    showToast('File ' + base + '.json berhasil diunduh.', 'success');
}

function upgradeLegacyWing(w, fallback) {
    if (w && Array.isArray(w.segments)) return w;
    const inW = parseFloat(w?.inner_w) || 0;
    const outW = parseFloat(w?.outer_w) || 0;
    const segs = [];
    if (inW > 0) segs.push(inW);
    if (outW > 0) segs.push(outW);
    return {
        segments: segs.length ? segs : [...fallback.segments],
        ut_stop_seg: inW > 0 ? 1 : 0,
        tip_ga: parseFloat(w?.tip_ga) ?? fallback.tip_ga,
    };
}

function importJSON(e) {
    const file = e.target.files[0];
    if (!file) return;
    const reader = new FileReader();
    reader.onload = () => {
        try {
            const parsed = JSON.parse(reader.result);
            if (!parsed || !Array.isArray(parsed.crown_segments) || !Array.isArray(parsed.crown_cap_gas)) {
                throw new Error('Format JSON tidak sesuai');
            }
            const base = JSON.parse(JSON.stringify(PRESET_SYM));
            const merged = Object.assign(base, parsed);
            merged.meta = Object.assign(base.meta, parsed.meta || {});
            merged.antenna = Object.assign(base.antenna, parsed.antenna || {});
            merged.compounds = Object.assign(base.compounds, parsed.compounds || {});
            merged.wing_right = upgradeLegacyWing(parsed.wing_right, base.wing_right);
            merged.wing_left  = upgradeLegacyWing(parsed.wing_left, base.wing_left);
            if (typeof parsed.wt_enabled === 'undefined') {
                merged.wt_enabled = (parsed.wing_right?.enabled || parsed.wing_left?.enabled) ? 1 : 0;
            }

            state = merged;
            renderAll();
            fetchLivePreview();
            generateTread(false);
            showToast('File JSON berhasil dimuat.', 'success');
        } catch (err) {
            showToast('File JSON tidak valid.', 'error');
        } finally {
            e.target.value = '';
        }
    };
    reader.readAsText(file);
}

document.addEventListener('keydown', (e) => {
    if ((e.key === 'ArrowUp' || e.key === 'ArrowDown') && e.target && e.target.tagName === 'INPUT' && e.target.type === 'number') {
        e.preventDefault();
    }
});
document.addEventListener('wheel', () => {
    if (document.activeElement && document.activeElement.type === 'number') {
        document.activeElement.blur();
    }
}, { passive: true });

renderAll();
</script>
</body>
</html>