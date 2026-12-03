@php
    $importoRetta = (float) $pagamento->importo;
    $nomePagatore = collect([$bambino->nome_padre, $bambino->nome_madre])->filter()->implode(' / ');
    if ($nomePagatore === '') {
        $nomePagatore = 'Genitore / Tutore di ' . $bambino->nome . ' ' . $bambino->cognome;
    }
    $dataRicevuta = $pagamento->data_pagamento ?? $dataStampa;
@endphp
<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Ricevuta n. {{ $numeroRicevuta }} - {{ $bambino->cognome }} {{ $bambino->nome }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        *, *::before, *::after {
            box-sizing: border-box;
        }

        body {
            background-color: #f1f5f9;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
            color: #0f172a;
            font-size: 13px;
            line-height: 1.4;
        }

        .receipt-wrapper {
            max-width: 820px;
            margin: 0 auto;
        }

        .receipt-sheet {
            width: 100%;
            background: #ffffff;
            border: 1.5px solid #475569;
            padding: 1.5rem 2rem;
            box-shadow: 0 4px 12px rgba(15, 23, 42, 0.06);
        }

        .receipt-top {
            border-bottom: 1.5px solid #0f172a;
            padding-bottom: 0.75rem;
            margin-bottom: 0.85rem;
        }

        .receipt-brand-title {
            font-size: 1.08rem;
            font-weight: 800;
            color: #0f172a;
            margin-bottom: 0.2rem;
        }

        .receipt-line-row {
            display: flex;
            align-items: baseline;
            border-bottom: 1px solid #64748b;
            padding: 0.35rem 0;
            margin-bottom: 0.55rem;
        }

        .receipt-line-label {
            font-weight: 600;
            color: #334155;
            min-width: 98px;
            font-size: 0.88rem;
        }

        .receipt-line-value {
            font-weight: 700;
            font-size: 0.98rem;
            color: #0f172a;
            flex: 1;
        }

        .receipt-detail-box {
            border-bottom: 1px solid #64748b;
            padding: 0.45rem 0 0.7rem 0;
            margin-bottom: 0.9rem;
        }

        .receipt-detail-line {
            font-family: "Courier New", Courier, monospace;
            font-weight: 700;
            font-size: 0.9rem;
            letter-spacing: 0.015em;
            color: #0f172a;
            padding: 0.2rem 0;
            border-bottom: 1px dotted #cbd5e1;
        }

        .receipt-detail-line:last-child {
            border-bottom: none;
        }

        .receipt-total-box {
            display: inline-block;
            border: 1.5px solid #0f172a;
            padding: 0.25rem 1rem;
            font-size: 1.05rem;
            font-weight: 800;
            font-family: monospace;
            background-color: #f8fafc;
        }

        .meta-footer {
            margin-top: 1rem;
            padding-top: 0.65rem;
            border-top: 1px dashed #cbd5e1;
            font-size: 0.76rem;
            color: #475569;
        }

        @page {
            size: A4 portrait;
            margin: 10mm 12mm;
        }

        @media print {
            html, body {
                background: #ffffff !important;
                padding: 0 !important;
                margin: 0 !important;
                width: 100% !important;
                height: auto !important;
                font-size: 12px !important;
                line-height: 1.35 !important;
            }
            .container-fluid, .container, .receipt-wrapper {
                padding: 0 !important;
                margin: 0 !important;
                max-width: 100% !important;
                width: 100% !important;
            }
            .no-print {
                display: none !important;
            }
            .receipt-sheet {
                box-shadow: none !important;
                margin: 0 !important;
                max-width: 100% !important;
                width: 100% !important;
                height: auto !important;
                min-height: 0 !important;
                border: 1.5px solid #0f172a !important;
                padding: 1rem 1.25rem !important;
                break-inside: avoid !important;
                page-break-inside: avoid !important;
            }
            .receipt-top {
                padding-bottom: 0.55rem !important;
                margin-bottom: 0.65rem !important;
            }
            .receipt-line-row {
                padding: 0.28rem 0 !important;
                margin-bottom: 0.4rem !important;
            }
            .receipt-detail-box {
                padding: 0.35rem 0 0.5rem 0 !important;
                margin-bottom: 0.7rem !important;
            }
            .receipt-detail-line {
                font-size: 0.85rem !important;
                padding: 0.16rem 0 !important;
            }
            .meta-footer {
                margin-top: 0.75rem !important;
                padding-top: 0.5rem !important;
            }
        }
    </style>
</head>
<body>
    <div class="container-fluid py-3 px-3 px-md-4 receipt-wrapper">
        <!-- Barra Strumenti (Nascosta durante la stampa) -->
        <div class="d-flex justify-content-between align-items-center mb-3 no-print">
            <a href="{{ $backUrl ?? route('pagamenti.index', ['mese' => $pagamento->mese_riferimento]) }}" class="btn btn-outline-secondary btn-sm rounded-1">
                &larr; {{ $backLabel ?? "Torna all'elenco pagamenti" }}
            </a>

            <button type="button" onclick="window.print()" class="btn btn-dark btn-sm rounded-1 px-3">
                Stampa documento
            </button>
        </div>

        <!-- Ricevuta Stile Bollettario Formale -->
        <div class="receipt-sheet">
            <div class="receipt-main">
                <!-- Intestazione Ente e Numero / Data Ricevuta -->
                <div class="receipt-top d-flex justify-content-between align-items-center gap-3">
                    <div>
                        <div class="receipt-brand-title">Asilo Nido &ldquo;Piccolo Mondo&rdquo;</div>
                        <div class="small text-secondary">
                            Via delle Fiabe, 12 &bull; 00100 Roma (RM)<br>
                            Tel. 06 12345678 &bull; P.IVA / C.F. 98765432101
                        </div>
                    </div>

                    <div class="text-end flex-shrink-0">
                        <div class="mb-1">
                            <span class="text-uppercase fw-bold text-primary me-2" style="letter-spacing: 0.04em;">RICEVUTA n.</span>
                            <span class="fs-6 fw-bolder font-monospace border-bottom border-dark px-2">{{ $numeroRicevuta }}</span>
                        </div>
                        <div>
                            <span class="fw-semibold text-secondary me-2">data</span>
                            <span class="fw-bold font-monospace border-bottom border-dark px-2">{{ $dataRicevuta->format('d/m/Y') }}</span>
                        </div>
                    </div>
                </div>

                <!-- Ricevuti da -->
                <div class="receipt-line-row">
                    <span class="receipt-line-label">Ricevuti da</span>
                    <span class="receipt-line-value text-uppercase">{{ $nomePagatore }}</span>
                </div>

                <!-- Importo in numero -->
                <div class="receipt-line-row">
                    <span class="receipt-line-label fs-6 fw-bold">&euro;</span>
                    <span class="receipt-line-value font-monospace fw-bold">{{ number_format($importoRetta, 2, ',', '.') }}</span>
                </div>

                <!-- Dettaglio Causale e Ripartizione Quote -->
                <div class="receipt-detail-box">
                    <div class="fw-semibold text-secondary small mb-1">per</div>
                    <div class="receipt-detail-line">
                        RETTA {{ strtoupper($pagamento->titolo_mese ?? $pagamento->mese_riferimento) }} {{ strtoupper($bambino->nome . ' ' . $bambino->cognome) }}, DI CUI:
                    </div>
                    <div class="receipt-detail-line">
                        - QUOTA A CARICO FAMIGLIA &euro; {{ number_format($agevolazioni['quota_a_carico_famiglia_ricevuta'], 2, ',', '.') }}
                    </div>
                    @if ($agevolazioni['nidi_gratis_idoneo'] && $agevolazioni['quota_nidi_gratis'] > 0)
                        <div class="receipt-detail-line">
                            - QUOTA PARTE NIDI GRATIS A.E. 2026/27 DECRETO 17418 DEL 31/7/26 &euro; {{ number_format($agevolazioni['quota_nidi_gratis'], 2, ',', '.') }}
                        </div>
                    @else
                        <div class="receipt-detail-line text-muted">
                            - QUOTA PARTE NIDI GRATIS A.E. 2026/27 &euro; 0,00 (non applicabile)
                        </div>
                    @endif
                </div>

                <!-- Totale & Firma -->
                <div class="d-flex justify-content-between align-items-end gap-3">
                    <div class="d-flex align-items-center gap-2">
                        <span class="fw-bolder text-uppercase small">TOTALE &euro;</span>
                        <span class="receipt-total-box">{{ number_format($importoRetta, 2, ',', '.') }}</span>
                    </div>

                    <div class="text-end">
                        <div class="border-bottom border-dark mt-2" style="width: 190px; margin-left: auto;"></div>
                    </div>
                </div>
            </div>

            <!-- Riferimenti Anagrafici e Pagamento -->
            <div class="meta-footer">
                <div class="d-flex justify-content-between align-items-center gap-2">
                    <div>
                        <strong>Minore:</strong> {{ $bambino->nome }} {{ $bambino->cognome }}
                        @if ($bambino->codice_fiscale)
                            &bull; C.F. <span class="font-monospace">{{ $bambino->codice_fiscale }}</span>
                        @endif
                        <br>
                        <strong>Frequenza:</strong> {{ $bambino->etichettaFrequenza() }}
                        @if ($bambino->email_genitori)
                            &bull; <strong>Email:</strong> {{ $bambino->email_genitori }}
                        @endif
                    </div>
                    <div class="text-end flex-shrink-0">
                        <strong>Metodo di pagamento:</strong> {{ $pagamento->metodo_pagamento ?? 'Bonifico Bancario' }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
