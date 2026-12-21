<?php if (!defined('ADMIN_PORTAL') && !defined('DOCTOR_PORTAL')) exit; ?>
<style>
    * { box-sizing: border-box; }
    body {
        margin: 0;
        background: #f4f8fb;
        color: #15354a;
        font: 15px/1.5 "Segoe UI", Arial, sans-serif;
        display: grid;
        grid-template-columns: 257px minmax(0, 1fr);
    }

    /* Sidebar */
    aside {
        position: sticky;
        top: 0;
        height: 100vh;
        overflow: auto;
        display: flex;
        flex-direction: column;
        background: #0c3044;
        padding: 25px 16px;
        gap: 26px;
    }
    .brand, .account, .person { display: flex; align-items: center; gap: 12px; overflow-wrap: anywhere; }
    .brand { color: white; font-size: 17px; line-height: 1.25; padding: 0 5px; }
    .brand img { width: 56px; height: 56px; object-fit: contain; background: white; border-radius: 13px; }
    .brand small { color: #8bdad3; font-size: 12px; font-weight: 400; margin-top: 5px; }
    nav { display: grid; gap: 5px; }
    nav a, .side-links a {
        color: #d1e5ed;
        border-radius: 9px;
        padding: 12px 14px;
        font-size: 14px;
        display: flex;
        align-items: center;
        gap: 12px;
    }
    nav a:hover, .side-links a:hover { color: white; background: #194459; text-decoration: none; }
    nav a[aria-current] { color: white; background: #087e85; }
    nav svg { flex: none; }
    .menu-button { display: none; }
    .side-links { margin-top: auto; padding-top: 16px; border-top: 1px solid #345567; }
    .side-links button { background: transparent; border: 1px solid #5d8495; width: 100%; margin-top: 8px; }

    /* Content and dashboard */
    main { width: 100%; max-width: 1650px; padding: 34px 4%; margin: auto; align-self: start; margin-top: 0; }
    header, .row, .toolbar, .inline { display: flex; flex-wrap: wrap; gap: 12px; align-items: center; }
    header, .row { justify-content: space-between; }
    header { margin-bottom: 20px; }
    header small { color: #08777d; letter-spacing: 2px; font-weight: 700; font-size: 11px; }
    .account b {
        display: grid;
        place-items: center;
        width: 40px;
        height: 40px;
        background: #d4efef;
        border-radius: 50%;
    }
    h1, h2 { margin: 0; line-height: 1.25; }
    h1 { font-size: clamp(26px, 3vw, 34px); letter-spacing: -0.8px; }
    h2 { font-size: 18px; }
    p, small, .stat span { color: #50697a; }
    small { display: block; font-size: 13px; }
    p { margin: 12px 0; }
    .intro { margin: -8px 0 24px; }
    .cards, .columns, .fields { display: grid; gap: 18px; }
    .cards { grid-template-columns: repeat(5, minmax(0,1fr)); gap: 14px; margin-bottom: 22px; }
    .columns, .fields { grid-template-columns: repeat(2, minmax(0,1fr)); }
    .columns { margin-bottom: 20px; }
    .columns .panel { margin: 0; }
    .stat, .panel {
        border-radius: 15px;
        background: white;
        border: 1px solid #dce8ee;
        box-shadow: 0 3px 10px #16394d06;
        padding: 22px;
        margin-bottom: 20px;
        overflow-wrap: anywhere;
    }
    .stat { border-top: 3px solid #45aaa9; padding: 15px 18px; margin: 0; }
    .stat:nth-child(5), .stat:nth-child(10) { border-top-color: #e6ab50; }
    .stat:hover { text-decoration: none; border-color: #087e8b; }
    .stat b { display: block; font-size: 30px; color: #123b50; }
    .stat span { font-size: 14px; font-weight: 500; }
    .chart h2 { margin-bottom: 20px; }
    .bar { display: grid; grid-template-columns: 78px 1fr 46px; gap: 10px; align-items: center; font-size: 13px; margin: 10px 0; }
    .bar div, .bar i { height: 10px; border-radius: 5px; background: #ebf3f6; display: block; }
    .bar i { background: #0e948e; }
    .chart:nth-child(2) .bar i { background: #3976aa; }
    .bar b { text-align: right; }

    /* Forms */
    a { color: #006f77; font-weight: 600; text-decoration: none; }
    a:hover { text-decoration: underline; }
    .toolbar { margin: 12px 0 20px; align-items: flex-end; }
    .panel .toolbar:last-child { margin-bottom: 0; }
    .toolbar input[type=search] { width: 325px; }
    .toolbar select, .toolbar input { width: auto; }
    .inline { gap: 7px; flex-wrap: nowrap; }
    .inline select { width: 132px; }
    .fields { margin-top: 20px; }
    .full { grid-column: 1 / -1; }
    label { font-weight: 600; font-size: 14px; min-width: 0; }
    label input, label select, label textarea { margin-top: 6px; display: block; }
    input, select, textarea, button, .button {
        font: inherit;
        font-size: 14px;
        font-weight: 400;
        color: #15354a;
        background: white;
        border: 1px solid #b9d0da;
        border-radius: 8px;
        padding: 10px 12px;
        width: 100%;
        min-height: 42px;
        max-width: 100%;
    }
    button, .button {
        width: auto;
        cursor: pointer;
        display: inline-block;
        background: #087781;
        border-color: transparent;
        color: white;
        font-weight: 600;
        text-align: center;
    }
    button:hover, .button:hover { background: #055262; text-decoration: none; }
    .secondary { background: #e8f5f6; color: #006770; }
    .secondary:hover { background: #d2eaeb; }
    .danger { background: #a33640; }
    :focus-visible { outline: 3px solid #40bcb7; outline-offset: 3px; }

    /* Tables and messages */
    .scroll { overflow-x: auto; }
    table { border-collapse: collapse; width: 100%; margin-top: 16px; font-size: 14px; }
    th, td { text-align: left; padding: 14px 12px; border-bottom: 1px solid #e2ecf0; overflow-wrap: normal; }
    th { background: #f1f7f9; color: #52697c; font-size: 13px; white-space: nowrap; }
    tr:last-child td { border: none; }
    td small, code { display: block; max-width: 205px; overflow-wrap: anywhere; margin-top: 4px; }
    code { font-size: 12px; color: #516f80; }
    .person img { width: 70px; height: 78px; object-fit: contain; border-radius: 10px; background: #f2f8fa; }
    .message { white-space: pre-wrap; border-left: 3px solid #b4dcde; padding-left: 15px; color: #16374b; }
    .badge { background: #eff3f5; color: #4c6272; border-radius: 20px; padding: 5px 10px; font-size: 13px; font-weight: 600; }
    .alert, .success { padding: 16px; border-radius: 10px; }
    .confirmed, .active, .success { background: #e2f6eb; color: #176340; }
    .pending, .unread { background: #fff1d4; color: #895100; }
    .cancelled, .inactive, .alert { background: #ffe8ed; color: #a42643; }
    .completed { background: #e4efff; color: #1c5696; }
    option { background: white; color: #15354a; }

    @media (max-width: 1150px) {
        .cards { grid-template-columns: repeat(3, minmax(0,1fr)); }
    }
    @media (max-width: 980px) {
        body { display: block; }
        aside { position: static; height: auto; gap: 12px; padding: 14px; display: grid; grid-template-columns: minmax(0,1fr) auto; align-items: center; }
        .menu-button { display: block; }
        nav, .side-links { grid-column: 1 / -1; }
        .menu-button[aria-expanded="false"] ~ nav,
        .menu-button[aria-expanded="false"] ~ .side-links { display: none; }
        .side-links { display: flex; gap: 8px; padding: 0; align-items: center; justify-content: space-between; }
        .side-links button { padding: 7px 14px; margin: 0; }
        main { padding: 22px 4%; }
    }
    @media (max-width: 680px) {
        .columns, .fields { grid-template-columns: 1fr; }
        .cards { grid-template-columns: repeat(2, minmax(0,1fr)); gap: 10px; }
        .panel, .stat { padding: 14px; }
        .toolbar, .row, .account { max-width: 100%; }
        .toolbar label, .toolbar label input, .toolbar select { width: 100%; }
        .intro { margin-top: 0; }
    }
    @media print {
        aside, .no-print, .account { display: none; }
        body { display: block; background: white; }
        main { padding: 0; }
        .panel { box-shadow: none; border: none; padding: 0; }
        .scroll { overflow: visible; }
        th, td { font-size: 10pt; padding: 5px; white-space: normal; overflow-wrap: anywhere; }
        tr { break-inside: avoid; }
        .bar { print-color-adjust: exact; }
    }
</style>
