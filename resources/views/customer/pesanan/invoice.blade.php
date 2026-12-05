@extends('layouts.app')

@section('content')

<style>
    .receipt-page {
        --rc-surface: #141418;
        --rc-panel: #1b1b22;
        --rc-panel-hover: #22222b;
        --rc-border: rgba(255, 255, 255, .09);
        --rc-border-strong: rgba(255, 255, 255, .16);
        --rc-text: #f8fafc;
        --rc-text-sub: #cbd5e1;
        --rc-muted: #94a3b8;
        --rc-shadow: 0 14px 32px rgba(0, 0, 0, .35);
        --rc-red-bg: rgba(225, 29, 46, .14);
        --rc-red-border: rgba(225, 29, 46, .32);
        --rc-paid-bg: rgba(22, 163, 74, .16);
        --rc-paid-text: #4ade80;
        --rc-paid-border: rgba(22, 163, 74, .32);
        --rc-warn-bg: rgba(245, 158, 11, .16);
        --rc-warn-text: #fbbf24;
        --rc-warn-border: rgba(245, 158, 11, .32);
        --rc-info-bg: rgba(37, 99, 235, .16);
        --rc-info-text: #60a5fa;
        --rc-info-border: rgba(37, 99, 235, .32);
        --rc-neutral-bg: rgba(148, 163, 184, .14);
        --rc-neutral-text: #cbd5e1;
        padding: 22px 0 42px;
        background: transparent;
        font-family: 'Inter', 'Segoe UI', Arial, sans-serif;
        color: var(--rc-text);
    }

    html[data-theme="light"] .receipt-page {
        --rc-surface: #ffffff;
        --rc-panel: #f8fafc;
        --rc-panel-hover: #f1f5f9;
        --rc-border: #e5e7eb;
        --rc-border-strong: #d1d5db;
        --rc-text: #0f172a;
        --rc-text-sub: #334155;
        --rc-muted: #64748b;
        --rc-shadow: 0 10px 24px rgba(15, 23, 42, .05);
        --rc-red-bg: #fff1f2;
        --rc-red-border: rgba(225, 29, 46, .2);
        --rc-paid-bg: #ecfff3;
        --rc-paid-text: #159447;
        --rc-paid-border: rgba(22, 163, 74, .28);
        --rc-warn-bg: #fff8e6;
        --rc-warn-text: #b77900;
        --rc-warn-border: rgba(245, 158, 11, .3);
        --rc-info-bg: #eef6ff;
        --rc-info-text: #2563eb;
        --rc-info-border: #d7e7ff;
        --rc-neutral-bg: #f1f5f9;
        --rc-neutral-text: #475569;
    }

    .page-header {
        max-width: 820px;
        margin: 0 auto 18px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 16px;
        padding: 0 10px;
    }

    .page-title-wrap {
        display: flex;
        align-items: center;
        gap: 14px;
    }

    .page-icon {
        width: 46px;
        height: 46px;
        border-radius: 15px;
        background: var(--rc-red-bg);
        color: #d71920;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
        flex-shrink: 0;
    }

    .page-title h4 {
        margin: 0;
        color: var(--rc-text);
        font-size: 21px;
        font-weight: 700;
        line-height: 1.35;
    }

    .page-title p {
        margin: 5px 0 0;
        color: var(--rc-muted);
        font-size: 13px;
        font-weight: 500;
        line-height: 1.5;
    }

    .brand-chip {
        border: 1px solid var(--rc-border);
        background: var(--rc-surface);
        color: var(--rc-text);
        border-radius: 999px;
        padding: 8px 14px;
        font-size: 13px;
        font-weight: 700;
        box-shadow: var(--rc-shadow);
        white-space: nowrap;
    }

    .brand-chip span {
        color: #d71920;
    }

    .receipt-actions {
        max-width: 820px;
        margin: 0 auto 16px;
        display: flex;
        justify-content: space-between;
        gap: 10px;
        flex-wrap: wrap;
        padding: 0 10px;
    }

    .btn-receipt {
        border-radius: 11px;
        padding: 9px 15px;
        font-size: 13px;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        gap: 7px;
        border: 1px solid transparent;
        text-decoration: none !important;
        transition: 0.2s ease;
        cursor: pointer;
    }

    .btn-back {
        background: var(--rc-panel);
        color: var(--rc-text) !important;
        border-color: var(--rc-border);
    }

    .btn-back:hover {
        background: var(--rc-panel-hover);
        color: var(--rc-text) !important;
        text-decoration: none;
    }

    .btn-print {
        background: #e11d2e;
        color: #ffffff !important;
        border-color: #e11d2e;
    }

    .btn-print:hover {
        background: #b91c1c;
        border-color: #b91c1c;
        color: #ffffff !important;
        text-decoration: none;
        transform: translateY(-1px);
    }

    .receipt-wrapper {
        max-width: 820px;
        margin: 0 auto;
        padding: 0 10px;
    }

    .receipt-card {
        background: var(--rc-surface);
        border: 1px solid var(--rc-border);
        border-radius: 22px;
        box-shadow: var(--rc-shadow);
        overflow: hidden;
    }

    .receipt-header {
        background: var(--rc-surface);
        color: var(--rc-text);
        padding: 24px 30px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 16px;
        border-bottom: 3px solid #e11d2e;
    }

    .receipt-brand {
        display: flex;
        align-items: center;
        gap: 13px;
    }

    .store-icon {
        width: 46px;
        height: 46px;
        border-radius: 15px;
        background: var(--rc-red-bg);
        border: 1px solid var(--rc-red-border);
        color: #d71920;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 19px;
        flex-shrink: 0;
    }

    .receipt-brand h2 {
        margin: 0;
        font-size: 20px;
        font-weight: 700;
        color: var(--rc-text);
        letter-spacing: -0.2px;
        line-height: 1.35;
    }

    .receipt-brand p {
        margin: 4px 0 0;
        font-size: 12px;
        color: var(--rc-muted);
        font-weight: 500;
        line-height: 1.5;
    }

    .receipt-id {
        text-align: right;
    }

    .receipt-id span {
        display: block;
        font-size: 11px;
        color: var(--rc-muted);
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 5px;
    }

    .receipt-id strong {
        font-size: 15px;
        color: var(--rc-text);
        font-weight: 700;
    }

    .receipt-total {
        padding: 30px 32px;
        background: var(--rc-red-bg);
        border-bottom: 1px solid var(--rc-border);
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 16px;
    }

    .total-label {
        color: var(--rc-muted);
        font-size: 12px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.35px;
        margin-bottom: 8px;
        line-height: 1.3;
    }

    .total-value {
        color: #d71920;
        font-size: 26px;
        font-weight: 800;
        line-height: 1.2;
        letter-spacing: -0.3px;
    }

    .status-pill {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 8px 12px;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 600;
        border: 1px solid transparent;
        white-space: nowrap;
        line-height: 1.3;
    }

    .status-pill i {
        font-size: 7px;
    }

    .status-paid {
        background: var(--rc-paid-bg);
        color: var(--rc-paid-text);
        border-color: var(--rc-paid-border);
    }

    .status-pending {
        background: var(--rc-warn-bg);
        color: var(--rc-warn-text);
        border-color: var(--rc-warn-border);
    }

    .status-shipped {
        background: var(--rc-info-bg);
        color: var(--rc-info-text);
        border-color: var(--rc-info-border);
    }

    .status-completed {
        background: var(--rc-paid-bg);
        color: var(--rc-paid-text);
        border-color: var(--rc-paid-border);
    }

    .status-other {
        background: var(--rc-neutral-bg);
        color: var(--rc-neutral-text);
        border-color: var(--rc-border);
    }

    .receipt-body {
        padding: 34px 32px 36px;
    }

    .simple-section {
        padding: 28px 0;
        border-bottom: 1px dashed var(--rc-border-strong);
    }

    .simple-section:first-child {
        padding-top: 0;
    }

    .simple-section:last-child {
        border-bottom: none;
        padding-bottom: 0;
    }

    .section-title {
        margin: 0 0 22px;
        padding-bottom: 12px;
        color: var(--rc-text);
        font-size: 18px;
        font-weight: 700;
        display: flex;
        align-items: center;
        gap: 9px;
        line-height: 1.4;
        border-bottom: 1px solid var(--rc-border);
        position: relative;
    }

    .section-title::after {
        content: "";
        position: absolute;
        left: 0;
        bottom: -1px;
        width: 92px;
        height: 3px;
        background: #d71920;
        border-radius: 999px;
    }

    .section-title i {
        color: #d71920;
        font-size: 15px;
    }

    .info-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 18px 36px;
    }

    .info-row {
        display: flex;
        flex-direction: column;
        gap: 7px;
    }

    .info-label {
        color: var(--rc-muted);
        font-size: 13px;
        font-weight: 500;
        line-height: 1.35;
    }

    .info-value {
        color: var(--rc-text-sub);
        font-size: 14px;
        font-weight: 600;
        line-height: 1.55;
        word-break: break-word;
    }

    .payment-status-text.is-paid {
        color: var(--rc-paid-text);
    }

    .payment-status-text.is-pending {
        color: var(--rc-warn-text);
    }

    .payment-method {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 6px 11px;
        border-radius: 999px;
        background: var(--rc-neutral-bg);
        border: 1px solid var(--rc-border);
        color: var(--rc-text);
        font-size: 12px;
        font-weight: 600;
        text-transform: uppercase;
        width: fit-content;
        line-height: 1.3;
    }

    .motor-delivery-card {
        border: 1px solid var(--rc-border);
        border-radius: 18px;
        background: var(--rc-surface);
        overflow: hidden;
    }

    .motor-card-row {
        display: grid;
        grid-template-columns: 1fr 180px;
        gap: 18px;
        padding: 20px 22px;
        border-bottom: 1px solid var(--rc-border);
        align-items: center;
    }

    .motor-card-row:last-child {
        border-bottom: none;
    }

    .motor-main {
        min-width: 0;
    }

    .motor-title {
        margin: 0 0 7px;
        color: var(--rc-text);
        font-size: 16px;
        font-weight: 700;
        line-height: 1.35;
    }

    .motor-desc {
        margin: 0;
        color: var(--rc-muted);
        font-size: 13px;
        font-weight: 500;
        line-height: 1.65;
    }

    .motor-price-box {
        text-align: right;
    }

    .motor-price-label {
        color: var(--rc-muted);
        font-size: 11px;
        font-weight: 600;
        margin-bottom: 5px;
        text-transform: uppercase;
        letter-spacing: 0.3px;
    }

    .motor-price-value {
        color: var(--rc-text);
        font-size: 15px;
        font-weight: 700;
        white-space: nowrap;
    }

    .delivery-box {
        background: var(--rc-panel);
        padding: 20px 22px;
    }

    .delivery-top {
        display: grid;
        grid-template-columns: 1fr 170px;
        gap: 18px;
        align-items: flex-start;
        padding-bottom: 18px;
        border-bottom: 1px dashed var(--rc-border-strong);
    }

    .delivery-title {
        margin: 0 0 7px;
        color: var(--rc-text);
        font-size: 15px;
        font-weight: 700;
        line-height: 1.35;
    }

    .delivery-desc {
        margin: 0;
        color: var(--rc-muted);
        font-size: 13px;
        font-weight: 500;
        line-height: 1.65;
    }

    .delivery-cost {
        text-align: right;
    }

    .delivery-cost-label {
        color: var(--rc-muted);
        font-size: 11px;
        font-weight: 600;
        margin-bottom: 5px;
        text-transform: uppercase;
        letter-spacing: 0.3px;
    }

    .delivery-cost-value {
        color: var(--rc-text);
        font-size: 15px;
        font-weight: 700;
        white-space: nowrap;
    }

    .delivery-info-grid {
        display: grid;
        grid-template-columns: 1fr;
        gap: 0;
        padding-top: 18px;
    }

    .delivery-info-item {
        padding-bottom: 0;
        border-bottom: none;
    }

    .delivery-info-item + .delivery-info-item {
        margin-top: 14px;
    }

    .delivery-info-item label {
        display: block;
        color: var(--rc-muted);
        font-size: 12px;
        font-weight: 600;
        margin-bottom: 7px;
    }

    .delivery-info-item p {
        margin: 0;
        color: var(--rc-text-sub);
        font-size: 13.5px;
        font-weight: 600;
        line-height: 1.65;
        word-break: break-word;
    }

    .delivery-total-row {
        margin-top: 18px;
        padding-top: 16px;
        border-top: 1px dashed var(--rc-border-strong);
        display: flex;
        justify-content: space-between;
        gap: 16px;
        align-items: center;
    }

    .delivery-total-row span {
        color: var(--rc-text-sub);
        font-size: 14px;
        font-weight: 600;
    }

    .delivery-total-row strong {
        color: #d71920;
        font-size: 18px;
        font-weight: 800;
        white-space: nowrap;
    }

    .receipt-note {
        margin-top: 20px;
        background: var(--rc-panel);
        border: 1px solid var(--rc-border);
        border-radius: 16px;
        padding: 15px 17px;
        color: var(--rc-muted);
        font-size: 13px;
        font-weight: 500;
        line-height: 1.7;
        text-align: center;
    }

    .receipt-note strong {
        color: var(--rc-text);
        font-weight: 700;
    }

    .receipt-footer {
        background: var(--rc-panel);
        border-top: 1px solid var(--rc-border);
        padding: 17px 24px;
        text-align: center;
        color: var(--rc-muted);
        font-size: 13px;
        font-weight: 500;
        line-height: 1.6;
    }

    .receipt-footer strong {
        color: var(--rc-text);
        font-weight: 700;
    }

    .receipt-footer span {
        color: #d71920;
    }

    @media (max-width: 768px) {
        .page-header,
        .receipt-header,
        .receipt-total {
            flex-direction: column;
            align-items: flex-start;
        }

        .receipt-id {
            text-align: left;
        }

        .receipt-actions {
            justify-content: flex-start;
        }

        .btn-receipt {
            width: 100%;
            justify-content: center;
        }

        .receipt-header,
        .receipt-total,
        .receipt-body {
            padding-left: 22px;
            padding-right: 22px;
        }

        .total-value {
            font-size: 24px;
        }

        .info-grid,
        .motor-card-row,
        .delivery-top,
        .delivery-info-grid {
            grid-template-columns: 1fr;
        }

        .motor-price-box,
        .delivery-cost {
            text-align: left;
        }

        .delivery-total-row {
            flex-direction: column;
            align-items: flex-start;
        }

        .section-title::after {
            width: 78px;
        }
    }

    @media print {
        .receipt-page {
            --rc-surface: #ffffff;
            --rc-panel: #fafafa;
            --rc-panel-hover: #f5f5f5;
            --rc-border: #eeeeee;
            --rc-border-strong: #dcdcdc;
            --rc-text: #151515;
            --rc-text-sub: #333333;
            --rc-muted: #777777;
            --rc-shadow: none;
            --rc-red-bg: #fff8f8;
            --rc-red-border: #ffd6d6;
            --rc-paid-bg: #ecfdf3;
            --rc-paid-text: #137a3a;
            --rc-paid-border: #9fdfb7;
            --rc-warn-bg: #fff7e6;
            --rc-warn-text: #b86b00;
            --rc-warn-border: #ffe5ac;
            --rc-info-bg: #eef6ff;
            --rc-info-text: #2563eb;
            --rc-info-border: #d7e7ff;
            --rc-neutral-bg: #f5f5f5;
            --rc-neutral-text: #555555;
        }

        @page {
            size: A4 portrait;
            margin: 8mm;
        }

        html,
        body {
            margin: 0 !important;
            padding: 0 !important;
            background: #ffffff !important;
            overflow: visible !important;
        }

        body * {
            visibility: hidden !important;
        }

        .receipt-wrapper,
        .receipt-wrapper * {
            visibility: visible !important;
        }

        .receipt-wrapper {
            position: absolute !important;
            left: 0 !important;
            top: 0 !important;
            width: 100% !important;
            max-width: 100% !important;
            margin: 0 !important;
            padding: 0 !important;
        }

        .page-header,
        .receipt-actions,
        .navbar,
        .topbar,
        .sidebar,
        .left-sidebar,
        .app-header,
        .main-header,
        .main-sidebar,
        .navbar-header,
        .breadcrumb,
        .footer,
        .bottom-nav,
        .sidebar-nav,
        header,
        footer,
        nav,
        aside {
            display: none !important;
            visibility: hidden !important;
        }

        .receipt-page {
            padding: 0 !important;
            margin: 0 !important;
            background: #ffffff !important;
        }

        .receipt-card {
            width: 100% !important;
            max-width: 100% !important;
            margin: 0 !important;
            border: none !important;
            border-radius: 0 !important;
            box-shadow: none !important;
            overflow: hidden !important;
        }

        .receipt-header {
            padding: 12px 16px !important;
            background: #ffffff !important;
            color: #151515 !important;
            border-bottom: 3px solid #151515 !important;
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }

        .store-icon {
            width: 34px !important;
            height: 34px !important;
            border-radius: 10px !important;
            font-size: 14px !important;
            background: #fff1f1 !important;
            color: #d71920 !important;
            border: 1px solid #ffd6d6 !important;
        }

        .receipt-brand h2 {
            font-size: 15px !important;
            color: #151515 !important;
        }

        .receipt-brand p,
        .receipt-id span {
            font-size: 9px !important;
            color: #858585 !important;
        }

        .receipt-id strong {
            font-size: 11px !important;
            color: #151515 !important;
        }

        .receipt-total {
            padding: 12px 16px !important;
            background: #fff8f8 !important;
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }

        .total-label {
            font-size: 9px !important;
            margin-bottom: 3px !important;
        }

        .total-value {
            font-size: 20px !important;
        }

        .status-pill {
            padding: 4px 8px !important;
            font-size: 9px !important;
        }

        .receipt-body {
            padding: 12px 16px !important;
        }

        .simple-section {
            padding: 8px 0 !important;
            page-break-inside: avoid !important;
            break-inside: avoid !important;
        }

        .section-title {
            font-size: 11px !important;
            margin-bottom: 8px !important;
            padding-bottom: 6px !important;
        }

        .section-title::after {
            width: 56px !important;
            height: 2px !important;
        }

        .info-grid {
            grid-template-columns: 1fr 1fr !important;
            gap: 5px 14px !important;
        }

        .delivery-info-grid {
            grid-template-columns: 1fr !important;
            gap: 0 !important;
        }

        .info-label {
            font-size: 9px !important;
        }

        .info-value {
            font-size: 10px !important;
            line-height: 1.2 !important;
        }

        .payment-method {
            font-size: 8.5px !important;
            padding: 3px 7px !important;
        }

        .motor-card-row {
            grid-template-columns: 1fr 120px !important;
            padding: 7px 10px !important;
            gap: 8px !important;
        }

        .motor-title,
        .delivery-title {
            font-size: 11px !important;
            margin-bottom: 2px !important;
            line-height: 1.2 !important;
        }

        .motor-desc,
        .delivery-desc {
            font-size: 9.5px !important;
            line-height: 1.25 !important;
        }

        .motor-price-label,
        .delivery-cost-label,
        .delivery-info-item label {
            font-size: 8px !important;
            margin-bottom: 2px !important;
        }

        .motor-price-value,
        .delivery-cost-value {
            font-size: 10px !important;
            text-align: right !important;
            white-space: nowrap !important;
        }

        .delivery-box {
            padding: 8px 10px !important;
        }

        .delivery-top {
            grid-template-columns: 1fr 100px !important;
            padding-bottom: 7px !important;
            gap: 8px !important;
        }

        .delivery-info-grid {
            padding-top: 7px !important;
        }

        .delivery-info-item + .delivery-info-item {
            margin-top: 5px !important;
        }

        .delivery-info-item p {
            font-size: 9.5px !important;
            line-height: 1.25 !important;
        }

        .delivery-total-row {
            padding-top: 7px !important;
            margin-top: 7px !important;
            font-size: 10px !important;
            flex-direction: row !important;
            align-items: center !important;
        }

        .delivery-total-row span {
            font-size: 10px !important;
        }

        .delivery-total-row strong {
            font-size: 11px !important;
        }

        .receipt-note {
            margin-top: 8px !important;
            padding: 7px 9px !important;
            font-size: 9px !important;
            line-height: 1.25 !important;
        }

        .receipt-footer {
            padding: 8px 12px !important;
            font-size: 9.5px !important;
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }
    }
</style>

@php
    $shipping = $order->shipping;
    $payment = $order->payment;

    $paymentMethod = strtolower(optional($payment)->metode ?? '-');
    $paymentStatus = strtolower(optional($payment)->status ?? $order->status ?? 'pending');
    $shippingStatus = strtolower(optional($shipping)->status ?? 'belum dikirim');
    $isDirectPayment = in_array($paymentMethod, ['tunai', 'cash'], true);

    $paymentMethodText = match($paymentMethod) {
        'cash' => 'Tunai',
        'tunai' => 'Tunai',
        'midtrans' => 'Midtrans',
        'non tunai' => 'Non Tunai',
        'bank_transfer' => 'Bank Transfer',
        'bca' => 'BCA VA',
        'bni' => 'BNI VA',
        'bri' => 'BRI VA',
        'mandiri' => 'Mandiri VA',
        'permata' => 'Permata VA',
        'qris' => 'QRIS',
        'gopay' => 'GoPay',
        'shopeepay' => 'ShopeePay',
        default => strtoupper($paymentMethod),
    };

    $shippingMethod = strtolower(optional($shipping)->metode_pengiriman ?? '');
    $shippingType = strtolower(optional($shipping)->jenis_pengiriman ?? '');
    $shippingAddress = optional($shipping)->alamat_pengiriman ?? optional($shipping)->alamat;

    $isPickup = $shippingMethod === 'pickup'
        || $shippingMethod === 'ambil di showroom'
        || $shippingType === 'pickup'
        || $shippingType === 'ambil di showroom'
        || empty($shippingAddress);

    $receiverName = optional($shipping)->nama_penerima
        ?? optional($order->customer)->nama
        ?? optional($order->user)->nama
        ?? '-';

    $receiverPhone = optional($shipping)->no_hp
        ?? optional($order->customer)->no_hp
        ?? optional($order->user)->no_hp
        ?? '-';

    $receiverEmail = optional($order->user)->email
        ?? optional($order->customer)->email
        ?? '-';

    $fullAddress = trim(
        (optional($shipping)->alamat ?? optional($shipping)->alamat_pengiriman ?? '') . ', ' .
        (optional($shipping)->kota ?? '') . ', ' .
        (optional($shipping)->kode_pos ?? '') . ', ' .
        (optional($shipping)->provinsi ?? ''),
        ' ,'
    );

    $subtotalUnit = 0;

    foreach ($order->orderItems as $item) {
        $subtotalUnit += ($item->harga ?? 0) * ($item->quantity ?? $item->qty ?? 1);
    }

    $shippingCost = optional($shipping)->ongkir ?? 0;
    $totalPayment = $order->total ?? ($subtotalUnit + $shippingCost);
@endphp

<div class="receipt-page">

    <div class="page-header">
        <div class="page-title-wrap">
            <div class="page-icon">
                <i class="fa fa-file-text-o"></i>
            </div>

            <div class="page-title">
                <h4>Bukti Transaksi</h4>
                <p>Bukti pembayaran transaksi penjualan motor bekas.</p>
            </div>
        </div>

        <div class="brand-chip">
            SIMO<span>RA</span>
        </div>
    </div>

    <div class="receipt-actions">
        <a href="{{ route('order.history') }}" class="btn-receipt btn-back">
            <i class="fa fa-arrow-left"></i>
            Kembali
        </a>

        @if($payment && $payment->no_invoice && !$isDirectPayment && !in_array($paymentStatus, ['paid', 'refunded'], true))
            <form action="{{ route('order.forcePaid', $order->id_order) }}" method="POST" style="display:flex;margin:0;">
                @csrf
                <button type="submit" class="btn-receipt btn-back">
                    <i class="fa fa-refresh"></i>
                    Cek Status Pembayaran
                </button>
            </form>
        @endif

        <button type="button" onclick="window.print()" class="btn-receipt btn-print">
            <i class="fa fa-print"></i>
            Cetak Bukti
        </button>
    </div>

    <div class="receipt-wrapper">
        <div class="receipt-card">

            <div class="receipt-header">
                <div class="receipt-brand">
                    <div class="store-icon">
                        <i class="fa fa-motorcycle"></i>
                    </div>

                    <div>
                        <h2>SIMORA</h2>
                        <p>Bukti Transaksi Penjualan Motor Bekas</p>
                    </div>
                </div>

                <div class="receipt-id">
                    <span>No. Transaksi</span>
                    <strong>#{{ $order->id_order }}</strong>
                </div>
            </div>

            <div class="receipt-total">
                <div>
                    <div class="total-label">Total Pembayaran</div>
                    <div class="total-value">
                        Rp {{ number_format($totalPayment, 0, ',', '.') }}
                    </div>
                </div>

                <div>
                    @if ($order->status == 'completed')
                        <span class="status-pill status-completed">
                            <i class="fa fa-check-circle"></i> Selesai
                        </span>
                    @elseif ($order->status_transaksi === 'Serah Terima')
                        <span class="status-pill status-shipped">
                            <i class="fa fa-handshake"></i> Menunggu Konfirmasi
                        </span>
                    @elseif ($order->status == 'shipped')
                        <span class="status-pill status-shipped">
                            <i class="fa fa-truck"></i> Dikirim
                        </span>
                    @elseif ($paymentStatus === 'paid')
                        <span class="status-pill status-paid">
                            <i class="fa fa-check-circle"></i> Lunas
                        </span>
                    @elseif ($paymentStatus === 'pending')
                        <span class="status-pill status-pending">
                            <i class="fa fa-clock-o"></i>
                            {{ $isDirectPayment ? 'Menunggu Showroom' : 'Menunggu Pembayaran' }}
                        </span>
                    @elseif (in_array($paymentStatus, ['expired', 'refunded']))
                        <span class="status-pill status-other">
                            <i class="fa fa-info-circle"></i>
                            {{ $paymentStatus === 'expired' ? 'Kedaluwarsa' : 'Refund' }}
                        </span>
                    @else
                        <span class="status-pill status-other">
                            <i class="fa fa-circle"></i> {{ ucfirst($order->status ?? 'Pending') }}
                        </span>
                    @endif
                </div>
            </div>

            <div class="receipt-body">

                <div class="simple-section">
                    <h5 class="section-title">
                        <i class="fa fa-info-circle"></i>
                        Informasi Transaksi & Pelanggan
                    </h5>

                    <div class="info-grid">
                        <div class="info-row">
                            <span class="info-label">Tanggal</span>
                            <span class="info-value">
                                {{ $order->created_at->format('d M Y, H:i') }} WIB
                            </span>
                        </div>

                        <div class="info-row">
                            <span class="info-label">Pembayaran</span>
                            <span class="info-value">
                                <span class="payment-method">
                                    <i class="fa fa-credit-card"></i>
                                    {{ $paymentMethodText }}
                                </span>
                            </span>
                        </div>

                        <div class="info-row">
                            <span class="info-label">Nama Pelanggan</span>
                            <span class="info-value">{{ $receiverName }}</span>
                        </div>

                        <div class="info-row">
                            <span class="info-label">No. HP</span>
                            <span class="info-value">{{ $receiverPhone }}</span>
                        </div>

                        <div class="info-row">
                            <span class="info-label">Email</span>
                            <span class="info-value">{{ $receiverEmail }}</span>
                        </div>

                        <div class="info-row">
                            <span class="info-label">Status Bayar</span>
                            <span class="info-value payment-status-text {{ $paymentStatus === 'paid' ? 'is-paid' : ($paymentStatus === 'pending' ? 'is-pending' : '') }}">
                                @if ($paymentStatus === 'paid')
                                    Lunas
                                @elseif ($paymentStatus === 'pending')
                                    {{ $isDirectPayment ? 'Menunggu konfirmasi showroom' : 'Menunggu pembayaran' }}
                                @elseif ($paymentStatus === 'expired')
                                    Kedaluwarsa
                                @elseif ($paymentStatus === 'refunded')
                                    Refund
                                @else
                                    {{ ucfirst($paymentStatus) }}
                                @endif
                            </span>
                        </div>
                    </div>
                </div>

                <div class="simple-section">
                    <h5 class="section-title">
                        <i class="fa fa-motorcycle"></i>
                        Informasi Motor & Pengiriman
                    </h5>

                    <div class="motor-delivery-card">

                        @foreach ($order->orderItems as $item)
                            @php
                                $qty = $item->quantity ?? $item->qty ?? 1;
                                $harga = $item->harga ?? optional($item->produk)->harga ?? 0;
                                $itemTotal = $harga * $qty;

                                $namaUnit = optional($item->produk)->nama_motor
                                    ?? optional($item->produk)->nama_produk
                                    ?? optional($item->produk)->nama
                                    ?? $item->nama_motor
                                    ?? $item->nama
                                    ?? 'Nama motor tidak tersedia';

                                $detailUnit = trim(
                                    (optional($item->produk)->merk ?? '') . ' • ' .
                                    (optional($item->produk)->tipe ?? '') . ' • ' .
                                    (optional($item->produk)->tahun ?? ''),
                                    ' •'
                                );
                            @endphp

                            <div class="motor-card-row">
                                <div class="motor-main">
                                    <h4 class="motor-title">{{ $namaUnit }}</h4>
                                    <p class="motor-desc">
                                        {{ $detailUnit ?: 'Detail unit belum tersedia' }} <br>
                                        Rp {{ number_format($harga, 0, ',', '.') }} × {{ $qty }} unit
                                    </p>
                                </div>

                                <div class="motor-price-box">
                                    <div class="motor-price-label">Subtotal Unit</div>
                                    <div class="motor-price-value">
                                        Rp {{ number_format($itemTotal, 0, ',', '.') }}
                                    </div>
                                </div>
                            </div>
                        @endforeach

                        <div class="delivery-box">
                            <div class="delivery-top">
                                <div>
                                    <h4 class="delivery-title">
                                        {{ $isPickup ? 'Ambil di Showroom' : 'Pengiriman ke Alamat' }}
                                    </h4>

                                    <p class="delivery-desc">
                                        @if($isPickup)
                                            Pengambilan unit dilakukan langsung di showroom sesuai jadwal yang telah dikonfirmasi.
                                        @else
                                            {{ optional($shipping)->kurir ?? '-' }}
                                            @if(optional($shipping)->layanan)
                                                ({{ optional($shipping)->layanan }})
                                            @endif

                                            @if(optional($shipping)->estimasi)
                                                <br>Estimasi {{ optional($shipping)->estimasi }}
                                            @endif
                                        @endif
                                    </p>
                                </div>

                                <div class="delivery-cost">
                                    <div class="delivery-cost-label">Biaya Kirim</div>
                                    <div class="delivery-cost-value">
                                        Rp {{ number_format($shippingCost, 0, ',', '.') }}
                                    </div>
                                </div>
                            </div>

                            <div class="delivery-info-grid">
                                <div class="delivery-info-item">
                                    <label>No. Resi</label>
                                    <p>{{ optional($shipping)->noresi ?? '-' }}</p>
                                </div>

                                <div class="delivery-info-item">
                                    <label>Alamat</label>
                                    <p>
                                        @if($isPickup)
                                            Showroom SIMORA
                                        @else
                                            {{ strip_tags($fullAddress) ?: '-' }}
                                        @endif
                                    </p>
                                </div>
                            </div>

                            <div class="delivery-total-row">
                                <span>Total Pembayaran</span>
                                <strong>Rp {{ number_format($totalPayment, 0, ',', '.') }}</strong>
                            </div>
                        </div>

                    </div>
                </div>

                <div class="receipt-note">
                    <strong>Catatan:</strong>
                    Bukti ini sah sebagai arsip transaksi pembelian unit motor pada Showroom SIMORA.
                </div>

            </div>

            <div class="receipt-footer">
                Terima kasih telah bertransaksi di <strong>SIMO<span>RA</span></strong>
            </div>

        </div>
    </div>

</div>

@endsection