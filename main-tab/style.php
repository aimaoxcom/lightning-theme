<!-- 后台页样式：含少量随配置变化的 PHP 插值，故保留为片段而非纯 css 文件 -->
<style>
.np-brandbar{display:flex;align-items:center;gap:12px;background:#fff;border:1px solid #e6e9ef;border-radius:10px;padding:16px 20px;margin:0 0 14px}
.np-brandbar .np-bl{width:40px;height:40px;border-radius:10px;display:grid;place-items:center;background:linear-gradient(135deg,#ff8a3d,#ff5a00);box-shadow:0 8px 18px -10px rgba(255,106,0,.9)}
.np-brandbar .np-bl svg{width:22px;height:22px;fill:#fff}
.np-brandbar .np-bn{font-size:19px;font-weight:800;color:#ff6a00;letter-spacing:.5px}
.np-brandbar .np-bv{background:#fff1e8;color:#e95f00;border:1px solid #ffd3b5;border-radius:20px;padding:2px 10px;font-size:12px;font-weight:600}
.np-brandbar .np-bd{color:#8a919c;font-size:12.5px;margin-left:auto}
.np-shell{display:flex;gap:16px;align-items:flex-start}
.np-side{flex:0 0 210px;background:#fff;border:1px solid #e3e6ec;border-radius:10px;padding:10px 8px;position:sticky;top:8px;max-height:calc(100vh - 24px);overflow:auto}
.np-main{flex:1;min-width:0}
.np-search{position:relative;margin:2px 2px 8px}
.np-search input{width:100%;box-sizing:border-box;padding:7px 9px 7px 27px;border:1px solid #dfe2e8;border-radius:7px;font-size:12.5px;background:#fafbfc;outline:none}
.np-search input:focus{border-color:#ffb27a;background:#fff}
.np-search i{position:absolute;left:8px;top:8px;width:12px;height:12px;border:2px solid #b9bec8;border-radius:50%;display:block}
.np-search i:after{content:'';position:absolute;left:9px;top:8px;width:5px;height:2px;background:#b9bec8;transform:rotate(45deg)}
.np-ng{margin-top:12px;padding-top:10px;border-top:1px solid #f0f2f6}
.np-ng:first-child{margin-top:0;padding-top:0;border-top:0}
.np-ng-t{display:flex;align-items:center;gap:7px;font-size:12.5px;color:#2f3542;font-weight:700;padding:0 9px 6px;letter-spacing:0}
.np-ng-t:before{content:'';display:block;width:3px;height:12px;border-radius:2px;background:#ff6a00;flex:0 0 auto}
.np-tab{display:flex;width:100%;align-items:center;justify-content:space-between;gap:6px;border:0;background:none;color:#4a5060;border-radius:6px;padding:7px 9px;font-size:13px;cursor:pointer;text-align:left;line-height:1.4}
.np-tab:hover{background:#f6f7fa}
.np-tab.is-on{background:#fff1e8;color:#e95f00;font-weight:600}
.np-tab .np-tb-n{font-size:11px;color:#e95f00;background:#fff;border:1px solid #ffd3b5;border-radius:9px;padding:0 6px;font-weight:600}
.np-tab.is-dim{opacity:.45}
.np-subs{display:flex;flex-wrap:wrap;gap:8px;margin:0 0 14px;padding-bottom:12px;border-bottom:1px solid #eef0f4}
.np-sub{position:relative;border:1px solid #e3e6ec;background:#fff;color:#4a5060;border-radius:20px;padding:7px 15px;font-size:13px;cursor:pointer;line-height:1.2}
.np-sub:hover{border-color:#ffb27a;color:#e95f00}
.np-sub.is-on{background:#ff6a00;border-color:#ff6a00;color:#fff;font-weight:600;box-shadow:0 2px 8px rgba(255,106,0,.22)}
.np-subdot{display:inline-block;width:6px;height:6px;border-radius:50%;background:#ff6a00;margin-left:6px;vertical-align:2px}
.np-sub.is-on .np-subdot{background:#fff}
.np-subpane{display:none}
.np-subpane.is-on{display:block}
.np-subtip{display:flex;gap:8px;align-items:flex-start;background:#fff8f1;border:1px solid #ffe0c7;border-left:3px solid #ff6a00;border-radius:6px;padding:9px 12px;margin:0 0 12px;font-size:12.5px;color:#8a5a34;line-height:1.75}
.np-subtip b{flex:0 0 auto;color:#e95f00;font-weight:700}
.np-pane.is-search .np-subpane{display:block}
.np-pane.is-search .np-subs{display:none}
.np-desc{border-left:3px solid #ffb27a;padding-left:10px}
.np-adv{margin:14px 0 0;border:1px solid #ffd3b5;border-radius:8px;background:#fffaf5;overflow:hidden}
.np-adv>summary{display:flex;align-items:center;gap:8px;cursor:pointer;padding:10px 12px;font-size:13px;color:#b95300;font-weight:600;outline:none;list-style:none;background:#fff4e8}
.np-adv>summary::-webkit-details-marker{display:none}
.np-adv>summary::marker{content:''}
.np-adv>summary:before{content:'▸';color:#ff6a00;font-size:12px;transition:transform .15s}
.np-adv[open]>summary:before{transform:rotate(90deg)}
.np-adv>summary:hover{background:#ffe9d5}
.np-adv[open]>summary{border-bottom:1px solid #ffe3cc;color:#a84b00}
.np-adv-n{background:#ff6a00;color:#fff;border-radius:9px;padding:1px 8px;font-size:11.5px;font-weight:700}
.np-adv-hint{margin-left:auto;color:#c98a55;font-size:12px;font-weight:400}
.np-adv .np-r{border-bottom:0;padding:0 12px}
.np-adv .np-r:first-of-type{padding-top:6px}
.np-setup{border:1px solid #ffd3b5;background:linear-gradient(180deg,#fff8f1,#fff);border-radius:10px;padding:12px 14px;margin:0 0 14px}
.np-setup-h{display:flex;align-items:center;gap:10px;margin-bottom:10px}
.np-setup-h b{font-size:14px;color:#c25a00}
.np-setup-x{margin-left:auto;border:0;background:none;color:#9ca2ae;font-size:12px;cursor:pointer}
.np-setup-x:hover{color:#e95f00}
.np-setup-steps{display:grid;grid-template-columns:repeat(3,1fr);gap:10px}
.np-step{display:flex;flex-direction:column;gap:3px;align-items:flex-start;text-align:left;border:1px solid #f0e3d6;background:#fff;border-radius:8px;padding:10px 12px;cursor:pointer;font-size:12.5px;color:#6b7280}
.np-step:hover{border-color:#ffb27a;box-shadow:0 2px 8px rgba(255,106,0,.08)}
.np-step i{font-style:normal;width:18px;height:18px;line-height:18px;text-align:center;background:#ff6a00;color:#fff;border-radius:50%;font-size:11px;font-weight:700}
.np-step b{color:#3d434e;font-size:13px}
@media (max-width:1000px){.np-shell{display:block}.np-side{position:static;max-height:none;margin-bottom:12px}.np-setup-steps{grid-template-columns:1fr}}
.np-pane{display:none}
.np-pane.is-on{display:block}
.np-g{margin:0 0 16px;border:1px solid #e3e6ec;border-radius:8px;overflow:hidden;background:#fff}
.np-g>h3{margin:0;padding:11px 16px;font-size:14px;background:#f7f8fa;border-bottom:1px solid #e3e6ec;color:#22262e}
.np-g>.np-desc{padding:9px 16px 0;color:#8a919c;font-size:12.5px;line-height:1.7}
.np-g>.np-c{padding:8px 16px 16px}
.np-r{display:flex;align-items:flex-start;gap:16px;padding:11px 0;border-bottom:1px dashed #eef0f4}
.np-r:last-child{border-bottom:0}
.np-grp{--np-gc:#ff6a00;border:1px solid #e3e7ef;border-left:3px solid var(--np-gc);border-radius:8px;background:#fafbfd;padding:4px 16px 8px;margin:10px 0 14px}
.np-grp-h{display:flex;flex-direction:column;align-items:flex-start;gap:4px;padding:10px 0 8px;border-bottom:1px solid #eef0f4;margin-bottom:2px}
.np-grp-h b{font-size:13px;color:var(--np-gc);font-weight:700}
.np-grp-h span{font-size:12px;color:#9ca2ae;line-height:1.6}
.np-grp-orange{--np-gc:#e95f00;background:#fffaf5;border-color:#f5e2d2}
.np-grp-blue{--np-gc:#1f6feb;background:#f7faff;border-color:#dbe6f8}
.np-grp-green{--np-gc:#1a8f5a;background:#f5fbf7;border-color:#d8ecdf}
.np-grp-purple{--np-gc:#6f42c1;background:#faf7ff;border-color:#e5dcf8}
.np-grp-gray{--np-gc:#5b6472;background:#f8f9fb;border-color:#e4e7ec}
.np-grp{border-left-color:var(--np-gc)}
.np-grp .np-r>.np-l{color:#4a515d}
.np-grp .np-r{border-bottom:1px dashed #eef0f4}
.np-grp .np-r:last-child{border-bottom:0}
.np-r>.np-l{flex:0 0 170px;color:#3d434e;font-size:13px;padding-top:7px}
.np-r>.np-f{flex:1;min-width:0}
.np-r .np-help{color:#9ca2ae;font-size:12px;line-height:1.7;margin-top:6px}
.np-in,.np-set select{width:100%;max-width:460px;padding:6px 10px;border:1px solid #dfe2e8;border-radius:4px;font-size:13px;background:#fff}
.np-adfill{display:flex;align-items:center;gap:9px;margin-top:8px;flex-wrap:wrap}
.np-adsw{width:22px;height:22px;border-radius:4px;flex:0 0 22px;box-shadow:inset 0 0 0 1px rgba(0,0,0,.12)}
.np-admeta{font-size:12.5px;color:#8a919c}
.np-set textarea{width:100%;min-height:92px;padding:8px 10px;border:1px solid #dfe2e8;border-radius:4px;font-size:13px;line-height:1.7;font-family:Consolas,Monaco,monospace}
.np-sw{display:inline-flex;align-items:center;gap:8px;font-size:13px;color:#3d434e;padding-top:5px}
.np-imgrow{display:flex;align-items:center;gap:10px;flex-wrap:wrap}
.np-imgrow .np-in{max-width:380px}
.np-thumb{width:74px;height:46px;border:1px solid #e6e9ef;border-radius:5px;background:#f4f5f7 center/cover no-repeat;flex:0 0 auto}
.np-btn{display:inline-flex;align-items:center;gap:5px;border:1px solid #ff6a00;color:#ff6a00;background:#fff;border-radius:5px;padding:6px 12px;font-size:12.5px;cursor:pointer}
.np-btn:hover{background:#ff6a00;color:#fff}
.np-btn.ghost{border-color:#dfe2e8;color:#6b7280}
.np-btn.ghost:hover{background:#f3f4f6;color:#374151}
.np-btn.danger{border-color:#e5b4b4;color:#c0392b}
.np-btn.danger:hover{background:#c0392b;border-color:#c0392b;color:#fff}
.np-btn.solid{background:#ff6a00;color:#fff}
.np-btn.solid:hover{background:#e95f00}
.np-btn:disabled,.np-btn[disabled]{opacity:.45;cursor:not-allowed;filter:grayscale(1)}
.np-danger-box{border:1px solid #f3c2c2;background:#fff5f5;border-radius:6px;padding:10px 12px;margin:6px 0 12px;color:#8a2c2c;font-size:12.5px;line-height:1.8}
.np-danger-box b{color:#c0392b}
.np-tag-modes{display:flex;flex-wrap:wrap;gap:10px 22px;margin-bottom:10px;align-items:flex-start}
.np-tag-modes label{display:inline-flex;flex:0 0 auto;width:auto;max-width:max-content;align-items:center;gap:6px;font-size:13px;cursor:pointer;padding:2px 0}
.np-tag-modes label input{margin:0;flex:0 0 auto}
.np-tag-modes label b{font-weight:600}
.np-danger-box ul{margin:6px 0 0 18px;padding:0}
.np-confirm-row{display:flex;align-items:center;gap:8px;flex-wrap:wrap;margin:10px 0 4px;padding:9px 12px;border:1px dashed #e8a0a0;border-radius:6px;background:#fffaf9}
.np-confirm-row label{font-size:12.5px;color:#7a3b3b}
.np-confirm-row label b{color:#c0392b}
.np-confirm-row input{flex:0 1 220px;padding:6px 9px;border:1px solid #e8b4b4;border-radius:4px;font-size:13px;background:#fff}
.np-confirm-row input.is-ok{border-color:#1e7e42;background:#f2fbf5}
.np-serp-wrap{display:flex;gap:14px;flex-wrap:wrap}
.np-serp{flex:1 1 360px;border:1px solid #e3e6ec;border-radius:8px;padding:12px 14px;background:#fff}
.np-serp h4{margin:0 0 8px;font-size:12.5px;color:#6b7280;font-weight:600;letter-spacing:.5px}
.np-serp-in{width:100%;box-sizing:border-box;padding:5px 8px;border:1px solid #dfe2e8;border-radius:4px;font-size:12.5px;margin-bottom:6px;background:#fff}
.np-serp-prev{margin-top:8px;padding:10px 12px;border:1px solid #eceff4;border-radius:8px;background:#fbfcfd}
.np-serp-t{color:#1a0dab;font-size:15px;line-height:1.5;word-break:break-all}
.np-serp-u{color:#0f7b3f;font-size:12px;margin:2px 0 3px;word-break:break-all}
.np-serp-d{color:#5f6368;font-size:12.5px;line-height:1.65;word-break:break-all}
.np-serp-meta{margin-top:6px;font-size:11.5px;color:#9ca2ae}
.np-serp-meta b{font-weight:600}
.np-serp-meta .is-over{color:#c0392b}
.np-pages-list{margin:0;padding:0;list-style:none}
.np-pages-list li{display:flex;align-items:center;gap:10px;padding:6px 0;border-bottom:1px dashed #eef0f4;font-size:12.5px}
.np-pg-name{flex:0 0 84px;color:#3d434e;font-weight:600}
.np-pg-ok{flex:0 0 auto;color:#1e7e42;background:#f0fbf4;border:1px solid #cbead6;border-radius:3px;padding:1px 6px}
.np-pg-no{flex:0 0 auto;color:#c0392b;background:#fff5f5;border:1px solid #f3c2c2;border-radius:3px;padding:1px 6px}
.np-pg-link{color:#ff6a00;text-decoration:none;word-break:break-all}
.np-pg-alias{font-size:11.5px;color:#8a919c;background:#f6f7fa;border:1px solid #eef0f4;border-radius:3px;padding:1px 6px;font-family:Consolas,Menlo,monospace}
.np-rep{border:1px solid #eef0f4;border-radius:6px;padding:10px 12px;margin-bottom:8px;background:#fcfcfd}
.np-rep .rowline{display:flex;gap:8px;align-items:center;flex-wrap:wrap}
.np-rep input{flex:1;min-width:140px;padding:6px 9px;border:1px solid #dfe2e8;border-radius:4px;font-size:13px}
.np-foot-row input:nth-of-type(1){flex:0 1 200px}
.np-foot-row input:nth-of-type(2){flex:1 1 320px}
.np-rep .np-thumb{width:84px;height:47px}
.np-rep .np-thumb-sm{width:34px;height:34px;background-size:contain;background-repeat:no-repeat;background-position:center;background-color:#fff;cursor:pointer}
.np-logo-box{width:72px;height:40px;box-sizing:border-box;flex:0 0 auto;border:1px dashed #dfe2e8;border-radius:6px;background:#fff;display:flex;align-items:center;justify-content:center;cursor:pointer;overflow:hidden;padding:3px}
.np-logo-box img{max-width:100%;max-height:100%;display:block;object-fit:contain}
.np-logo-box.is-empty::after{content:'+';color:#b8bfc9;font-size:18px;line-height:1}
.np-logo-box:hover{border-color:#ff6a00}
.np-brandrow .np-in-sm{max-width:150px}
.np-brandrow .np-in{max-width:140px}
.np-logo-row{display:grid;grid-template-columns:72px minmax(80px,1fr) minmax(110px,1.5fr) auto;gap:8px;align-items:center}
@media (max-width:640px){.np-logo-row{grid-template-columns:72px 1fr auto}}
.np-logo-row .np-btn{padding:0 10px;height:30px;font-size:12px;flex:0 0 auto}
.np-logo-row input[type="text"]{flex:1 1 110px;min-width:80px}
.np-brandrow input[type="file"],.np-logo-row input[type="file"]{display:none}
.np-note{padding:10px 14px;border-radius:6px;font-size:13px;margin-bottom:14px}
.np-note.ok{background:#eefbf2;border:1px solid #c9eed5;color:#1e7e42}
.np-table{width:100%;border-collapse:collapse;font-size:12.5px}
.np-table th,.np-table td{border-bottom:1px solid #eef0f4;padding:8px 10px;text-align:left}
.np-table th{background:#f7f8fa;color:#4a5060;font-weight:600}
.np-table a{color:#ff6a00}
.np-savebar{position:sticky;bottom:0;z-index:5;background:#fff;border-top:1px solid #e3e6ec;padding:12px 16px;display:flex;align-items:center;gap:14px}
.np-pane.is-on{padding-bottom:76px}
.np-slider-row .rowline .np-thumb{width:60px;height:34px}
.np-copy{cursor:pointer;color:#ff6a00;border:0;background:none;font-size:12.5px;padding:0}
.np-verline{color:#8a919c;font-size:12px}

/* 2.1.1 起：原先写在标签上的静态样式统一收编为 class */
.np-il-002535{margin-top:12px}
.np-il-04b6ab{font-size:12px;color:#6b7280}
.np-il-0998cf{margin:0 0 10px}
.np-il-0b3064{display:flex;gap:8px;flex-wrap:wrap;margin-top:10px}
.np-il-1386d5{margin:0}
.np-il-168e84{flex:1;min-width:150px}
.np-il-1dfda9{width:180px}
.np-il-291674{width:300px}
.np-il-2c0bd1{margin:0 0 10px;color:#8a919c;font-size:12.5px;line-height:1.9}
.np-il-30888a{flex:0 0 56px;color:#8a919c;font-size:12.5px}
.np-il-3447b2{width:270px}
.np-il-35ff70{display:none;margin:2px 4px 6px}
.np-il-3658d0{flex:0 0 100px}
.np-il-36eedc{display:flex;gap:8px;align-items:center;flex-wrap:wrap}
.np-il-3bb4f8{margin:8px 0 6px}
.np-il-5371db{margin-top:10px}
.np-il-53896a{margin-top:0}
.np-il-57f686{flex:1;min-width:260px}
.np-il-5ef9f8{color:#1e7e42}
.np-il-66ee75{width:190px}
.np-il-6d5673{width:100%}
.np-il-729192{width:130px}
.np-il-72fafc{display:flex;align-items:center;gap:10px;flex-wrap:wrap}
.np-il-7b62ef{flex:1;min-width:240px}
.np-il-83713f{flex:1;min-width:140px}
.np-il-87f40b{background:' . $dm['bg'] . ';border:2px dashed ' . $dm['c'] . ';border-radius:8px;'
        . 'min-height:' . $dm['h'] . 'px;display:flex;flex-direction:column;align-items:center;justify-content:center;gap:4px;'
        . 'color:' . $dm['c'] . ';font-family:\'Microsoft YaHei\',sans-serif;padding:10px;text-align:center}
.np-il-8db8d8{width:80px}
.np-il-957822{width:150px}
.np-il-9e3c4c{margin-top:6px}
.np-il-a1e601{margin:0 0 10px;background:#fff8f1;border:1px solid #ffe0c7;border-radius:6px;padding:9px 12px}
.np-il-a69329{color:#c0392b}
.np-il-aca529{margin:0 0 12px;color:#4a5060;font-size:13px;line-height:1.9}
.np-il-ad96b6{flex:0 1 230px;padding:6px 9px;border:1px solid #dfe2e8;border-radius:4px;font-size:13px}
.np-il-b1732b{display:flex;gap:10px;align-items:center;flex-wrap:wrap}
.np-il-b89a77{margin-top:22px}
.np-il-c78f49{width:90px}
.np-il-cb4589{display:none}
.np-il-ced524{flex:0 0 26px;color:#b9bec8;font-size:12.5px}
.np-il-d03123{max-width:680px}
.np-il-d43169{margin-top:8px}
.np-il-d757dd{flex:0 0 190px;padding:6px 9px;border:1px solid #dfe2e8;border-radius:4px;font-size:13px}
.np-il-dbe070{font-size:14px;font-weight:700;letter-spacing:1px}
.np-il-e7bad4{margin:8px 0 10px;color:#4b5563;font-size:13px}
.np-il-ee0435{width:100px}
.np-il-f086a2{padding:9px 26px;font-size:13.5px}
.np-il-07f6e7{flex:0 1 220px;min-width:150px}
.np-il-168e84{flex:1;min-width:150px}
.np-il-3658d0{flex:0 0 100px}
.np-il-57f686{flex:1;min-width:260px}
.np-il-7b62ef{flex:1;min-width:240px}
.np-il-83713f{flex:1;min-width:140px}
.np-il-890011{flex:1;min-width:200px}
.np-il-cb4589{display:none}
</style>
