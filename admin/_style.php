<?php // admin/_style.php ?>
<style>
  body{font-family:system-ui,Segoe UI,Arial; margin:0; background:#0f1115; color:#e7eaf0;}
  .wrap{max-width:1100px; margin:40px auto; padding:0 18px;}
  .topbar{display:flex; align-items:center; justify-content:space-between; gap:12px; margin-bottom:18px;}
  .brand{font-weight:900; letter-spacing:.6px;}
  .card{background:#151925; border:1px solid rgba(255,255,255,.08); border-radius:16px; padding:16px; box-shadow: 0 20px 60px rgba(0,0,0,.35);}
  .btn{display:inline-block; padding:10px 14px; border-radius:12px; border:1px solid rgba(255,255,255,.12); background:#1d2440; color:#fff; font-weight:800; text-decoration:none; cursor:pointer;}
  .btn:hover{opacity:.9}
  .btn.danger{background:#3a1a1f}
  .btn.ghost{background:transparent}
  .grid{display:grid; grid-template-columns:1fr 1fr; gap:12px;}
  label{display:block; font-weight:800; font-size:12px; opacity:.85; margin:10px 0 6px;}
  input, textarea, select{
    width:100%; padding:12px 12px; border-radius:12px;
    border:1px solid rgba(255,255,255,.12); background:#0f1320; color:#fff;
  }
  textarea{min-height:110px; resize:vertical;}
  table{width:100%; border-collapse:collapse; overflow:hidden; border-radius:14px;}
  th,td{padding:12px 10px; border-bottom:1px solid rgba(255,255,255,.08); text-align:left; font-size:14px;}
  th{opacity:.75; font-weight:900; font-size:12px; letter-spacing:.6px; text-transform:uppercase;}
  .muted{opacity:.7}
  .row-actions{display:flex; gap:8px; flex-wrap:wrap;}
  .thumb{width:54px;height:54px;border-radius:12px;background:#0f1320;background-size:cover;background-position:center;border:1px solid rgba(255,255,255,.10);}
  .flash{padding:12px 14px; border-radius:14px; margin-bottom:12px; font-weight:800;}
  .ok{background:rgba(50,210,120,.14); border:1px solid rgba(50,210,120,.25);}
  .err{background:rgba(255,80,80,.14); border:1px solid rgba(255,80,80,.25);}
  @media (max-width:900px){ .grid{grid-template-columns:1fr;} }
</style>