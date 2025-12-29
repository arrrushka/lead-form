<!doctype html>
<html lang="ru">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>SVOYDOM — заявка</title>

  <style>
    :root{
      --bg1:#f3f6f4;
      --bg2:#eef2ef;

      --card: rgba(255,255,255,.75);
      --stroke: rgba(15,23,42,.08);

      --text:#0f172a;
      --muted:#64748b;

      --green:#00a651;

      --shadow: 0 30px 80px rgba(15,23,42,.12);
      --radius: 22px;
    }

    *{ box-sizing:border-box; }
    html,body{ height:100%; }

    body{
      margin:0;
      font-family: Inter, system-ui, -apple-system, Segoe UI, Roboto, Arial;
      color: var(--text);
      background:
        radial-gradient(900px 500px at 15% 20%, #e8f5ee, transparent 60%),
        radial-gradient(900px 500px at 85% 30%, #f1f5f9, transparent 60%),
        linear-gradient(180deg, var(--bg1), var(--bg2));
      display:grid;
      place-items:center;
      padding: 28px 16px;
    }

    .wrap{
      width:min(980px, 100%);
      display:grid;
      grid-template-columns: 1.1fr .9fr;
      gap: 24px;
    }

    @media (max-width: 900px){
      .wrap{ grid-template-columns: 1fr; }
    }

    .panel{
      border: 1px solid var(--stroke);
      background: linear-gradient(180deg, rgba(255,255,255,.9), rgba(255,255,255,.7));
      backdrop-filter: blur(12px);
      border-radius: var(--radius);
      box-shadow: var(--shadow);
    }

    /* ---------- LEFT ---------- */

    .hero{
      padding: 36px;
      display:flex;
      flex-direction:column;
      justify-content:space-between;
      min-height: 420px;
    }

    .brand{
      display:flex;
      align-items:center;
      gap:14px;
    }

    .brand img{
      height:42px;
      padding:10px 16px;
      background:#fff;
      border-radius:14px;
      box-shadow:0 8px 24px rgba(0,0,0,.08);
    }

    .headline{
      margin-top: 32px;
    }

    .headline h2{
      margin:0 0 12px;
      font-size: 32px;
      line-height:1.2;
      letter-spacing:-.4px;
    }

    .headline .sub{
      margin:0 0 20px;
      color: var(--muted);
      font-size: 15px;
      line-height: 1.6;
      max-width: 52ch;
    }

    .chips{
      display:flex;
      flex-wrap:wrap;
      gap:10px;
    }

    .chip{
      font-size: 13px;
      color:#065f46;
      background:#ecfdf5;
      border:1px solid #a7f3d0;
      padding: 8px 12px;
      border-radius: 999px;
    }

    .footer-note{
      margin-top: auto;
      padding-top: 18px;
      color: var(--muted);
      font-size: 13px;
      border-top: 1px solid var(--stroke);
    }

    /* ---------- FORM ---------- */

    .form{
      padding: 36px;
      display:flex;
      flex-direction:column;
      gap: 16px;
    }

    .form h3{
      margin:0;
      font-size: 20px;
      letter-spacing:.2px;
    }

    .form .hint{
      margin-top:-6px;
      color: var(--muted);
      font-size: 14px;
    }

    .row{
      display:grid;
      grid-template-columns: 1fr 1fr;
      gap: 14px;
    }

    @media (max-width: 520px){
      .row{ grid-template-columns: 1fr; }
    }

    label{
      display:block;
      font-size: 12px;
      color: var(--muted);
      margin-bottom:6px;
    }

    .field{
      width:100%;
      border-radius: 14px;
      border: 1px solid var(--stroke);
      background:#fff;
      color: var(--text);
      padding: 14px 14px;
      outline: none;
      font-size:14px;
    }

    .field:focus{
      border-color: var(--green);
      box-shadow: 0 0 0 4px rgba(0,166,81,.15);
    }

    textarea.field{
      min-height: 96px;
      resize: vertical;
    }

    select.field{
      appearance:none;
      background-image:
        linear-gradient(45deg, transparent 50%, var(--green) 50%),
        linear-gradient(135deg, var(--green) 50%, transparent 50%);
      background-position:
        calc(100% - 22px) calc(50% - 3px),
        calc(100% - 16px) calc(50% - 3px);
      background-size:6px 6px;
      background-repeat:no-repeat;
      cursor:pointer;
    }

    .actions{
      display:flex;
      gap:12px;
      margin-top:10px;
    }

    .btn{
      border: 0;
      border-radius: 16px;
      padding: 14px 18px;
      cursor:pointer;
      font-weight:600;
      font-size:14px;
    }

    .btn-primary{
      background: linear-gradient(90deg, #00a651, #00c060);
      color:#fff;
      box-shadow:0 12px 30px rgba(0,166,81,.3);
    }

    .btn-secondary{
      background:#fff;
      color:var(--muted);
      border:1px solid var(--stroke);
    }

    .privacy{
      font-size:12px;
      color: var(--muted);
      line-height:1.5;
    }

	/* ===========================
	   BITRIX FORM — CLEAN UI
	   =========================== */
	
	/* общий контейнер */
	.b24-wrapper{
	  margin-top: 6px;
	}

	/* убираем лишние фоны */
	.b24-form-wrapper,
	.b24-form-content{
	  background: transparent !important;
	  padding: 0 !important;
	}
	
	/* лейблы — легче и аккуратнее */
	.b24-form-field-label{
	  font-size:12px !important;
	  font-weight:500 !important;
	  color: var(--muted) !important;
	  margin-bottom:6px !important;
	}


	.b24-form-control.b24-form-control-alert{
	  border-color:#ef4444 !important;
	  box-shadow:0 0 0 3px rgba(239,68,68,.15) !important;
	}

	/* фокус — мягкий, зелёный */
	.b24-form-control:focus{
	  border-color: var(--green) !important;
	  box-shadow: 0 0 0 4px rgba(0,166,81,.15) !important;
	}
	
	/* расстояния между полями */
	.b24-form-field{
	  margin-bottom:16px !important;
	}
	
	/* кнопка — легче и современнее */
	.b24-form-btn{
	  width:100% !important;
	  height:50px !important;
	  border-radius:16px !important;
	  background: linear-gradient(90deg,#00a651,#00c060) !important;
	  box-shadow:0 12px 30px rgba(0,166,81,.28) !important;
	  font-size:15px !important;
	  font-weight:600 !important;
	  letter-spacing:.2px;
	}
	
	/* hover */
	.b24-form-btn:hover{
	  transform: translateY(-1px);
	  box-shadow:0 16px 40px rgba(0,166,81,.34) !important;
	}
	
	/* убираем служебные подписи, если мешают */
	.b24-form-sign{
	  display:none !important;
	}
	
	/* чекбоксы (согласие) */
	.b24-form-field-agreement{
	  font-size:12px !important;
	  color: var(--muted) !important;
	  line-height:1.4;
	}

/* ===========================
   WOW MAINTENANCE HERO
   =========================== */
	
	.maintenance-hero{
	  width:100%;
	  max-width:980px;
	  margin: 0 auto 48px;
	  padding: 48px 40px;
	  text-align:center;
	  border-radius:36px;
	  position:relative;
	  background:
		radial-gradient(600px 200px at 50% -20%, rgba(0,166,81,.12), transparent 60%),
		linear-gradient(180deg,#ffffff,#f7faf9);
	
	  box-shadow:
		0 10px 30px rgba(15,23,42,.06),
		0 60px 120px rgba(15,23,42,.10);
	}
	
	/* маленький статус-бейдж */
	.maintenance-badge{
	  display:inline-block;
	  margin-bottom:18px;
	  padding:8px 14px;
	  border-radius:999px;
	  font-size:12px;
	  font-weight:600;
	  letter-spacing:.3px;
	  color:#065f46;
	  background:#ecfdf5;
	  border:1px solid #a7f3d0;
	}
	
	/* ВАУ-ЗАГОЛОВОК */
	.maintenance-hero h1{
	  margin:0 0 10px;
	  font-size: clamp(40px, 5vw, 64px);
	  font-weight:800;
	  letter-spacing:-1px;
	  line-height:1.05;
	
	  background: linear-gradient(
		90deg,
		#0f172a,
		#065f46,
		#0f172a
	  );
	  -webkit-background-clip:text;
	  -webkit-text-fill-color:transparent;
	}

	/* подзаголовок */
	.maintenance-hero p{
	  margin:0 auto;
	  max-width:720px;
	  font-size:18px;
	  line-height:1.7;
	  color:var(--muted);
	}
	
	/* ===========================
	   GRINCH PEEK — LEFT SIDE 😈
	   =========================== */
	
	.grinch-peek-left{
	  position: fixed;
	  left: -250px;              /* стартует ЗА экраном слева */
	  bottom: -80px;              /* на уровне формы */
	  width: 340px;
	  z-index: 50;
	  pointer-events: none;
	
	  animation: grinch-sneak-left 10s ease-in-out infinite;
	}
	
	.grinch-peek-left img{
	  width:100%;
	  display:block;
	  border-radius:50%;
	  filter: drop-shadow(0 20px 30px rgba(0,0,0,.25));
	}
	
	/* СЦЕНАРИЙ:
	   0–30%   — прячется
	   35–60%  — выглядывает
	   65–75%  — "ехидно смотрит"
	   80–100% — уходит
	*/
	@keyframes grinch-sneak-left{
	  0%{
		transform: translateX(0) rotate(0deg);
		opacity:0;
	  }
	
	  30%{
		opacity:0;
	  }
	
	  40%{
		transform: translateX(150px) rotate(2deg);
		opacity:1;
	  }

	  60%{
		transform: translateX(180px) rotate(2deg);
		opacity:1;
	  }
	
	  75%{
		transform: translateX(180px) rotate(1deg);
		opacity:1;
	  }
	
	  100%{
		transform: translateX(0) rotate(0deg);
		opacity:0;
	  }
	}

  </style>
</head>

<body>

<header class="maintenance-hero">
	<p>Сайт временно недоступен<br></p>

  <div class="maintenance-badge">Технические работы</div>

  <h1>
    Мы скоро вернёмся
  </h1>

<p><br>Вы можете оставить заявку ниже, и мы свяжемся с вами в ближайшее время</p>

</header>


<main class="wrap">

  <!-- LEFT -->
  <section class="panel hero">
    <div class="brand">
      <img src="images/logo.png" alt="SVOYDOM">
    </div>

    <div class="headline">
      <h2>Супермаркет недвижимости</h2>
      <p class="sub">
        SVOYDOM — платформа по покупке, продаже и подбору недвижимости.
        Мы сопровождаем клиентов на всех этапах сделки.
      </p>

      <div class="chips">
        <div class="chip">Проверенные объекты</div>
        <div class="chip">Экспертная консультация</div>
        <div class="chip">Полное сопровождение</div>
      </div>
    </div>

    <div class="footer-note">
      © <span id="year"></span> SVOYDOM · Супермаркет недвижимости
    </div>
  </section>

 <!-- RIGHT -->
	<section class="panel form">
	  <h3>Оставить заявку</h3>
	  <p class="hint">Заполните форму — это займёт меньше минуты</p>
	
	  <!-- BITRIX24 FORM -->
	  <div class="b24-wrapper">
		<script
		  data-b24-form="inline/267/ldh2kd"
		  data-skip-moving="true">
		  (function(w,d,u){
			var s=d.createElement('script');
			s.async=true;
			s.src=u+'?'+(Date.now()/180000|0);
			var h=d.getElementsByTagName('script')[0];
			h.parentNode.insertBefore(s,h);
		  })(window,document,'https://crmsvoydom.kz/upload/crm/form/loader_267_ldh2kd.js');
		</script>
	  </div>
	
	  <p class="privacy">
		Нажимая «Отправить», вы соглашаетесь на обработку персональных данных
	  </p>
	</section>

</main>

<script>
  document.getElementById('year').textContent = new Date().getFullYear();
</script>

<div class="grinch-peek-left">
  <img src="images/grinch1.webp" alt="Grinch peeking">
</div>

</body>
</html>
