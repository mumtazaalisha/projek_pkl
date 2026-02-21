<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Form Berhasil Dikirim</title>

<link href="https://fonts.googleapis.com/css2?family=Google+Sans:wght@400;500;700&display=swap" rel="stylesheet">

<style>
*{
    box-sizing: border-box;
}

body { 
    margin: 0; 
    padding: 0; 
    background: linear-gradient(135deg, #90e0ef, #0077b6); 
    font-family: 'Google Sans', Arial, sans-serif; 
    display: flex; 
    justify-content: center; 
    align-items: center; 
    height: 100vh; 
} 
.card {
    background: #fff;
    width: 90%;      /* selalu menyesuaikan lebar layar */
    max-width: 600px; /* tidak lebih dari 600px di desktop */
    padding: 20px;    /* padding lebih kecil supaya teks muat di phone */
    border-radius: 12px;
    box-shadow: 0 4px 20px rgba(0,0,0,0.08);
    text-align: left;
}

.card h1 { 
    font-size: 28px; 
    margin-bottom: 15px; 
    color: #202124; 
} 
.card p { 
    font-size: 16px; 
    color: #5f6368; 
    line-height: 1.6; 
} 
.highlight { 
    color: #1a73e8; 
    font-weight: 500; 
} 
.footer { 
    margin-top: 30px; 
    font-size: 13px; 
    color: #777; 
    text-align: center; 
} 
.btn-home { 
    display: inline-block; 
    margin-top: 25px; 
    padding: 10px 18px; 
    background-color: #1f3a63; 
    color: #fff; 
    text-decoration: none; 
    border-radius: 6px; 
    font-size: 14px; 
    
} 
.btn-home:hover { 
    background-color: #1f3a63; 
    transform:translateY(-2px);
    transition:0.25s;
    box-shadow:0 8px 20px rgba(0,0,0,0.15);
}

/* ===== LOGIN FINAL DEADLINE MODE ===== */

.login-wrapper{
    margin-top: 25px;
    display: flex;
    justify-content: center;
}

.login-link{
    position: relative;
    display: inline-block;
    padding: 0 70px;
    color: #1f3a63;
    font-weight: 500;
    font-size: clamp(13px, 3vw, 16px);
}

/* Panah kiri */
.login-link::before{
    content: "";
    position: absolute;
    left: 0;
    top: 50%;
    transform: translateY(-50%);
    width: 70px;
    height: 70px;
    background: url("https://www.gambaranimasi.org/data/media/111/animasi-bergerak-panah-0210.gif") no-repeat center/contain;
}

/* Panah kanan */
.login-link::after{
    content: "";
    position: absolute;
    right: 0;
    top: 50%;
    transform: translateY(-50%);
    width: 70px;
    height: 70px;
    background: url("https://www.gambaranimasi.org/data/media/111/animasi-bergerak-panah-0211.gif") no-repeat center/contain;
}

.login-link:hover{
    transform: scale(1.02);
    opacity: 0.9;
}



</style>
</head>

<body>

<div class="card">
    <h1>Selamat! 🎉</h1>

    <p>Anda telah berhasil mengisi form.</p>

    <p>
        Silakan tunggu chat dari admin melalui 
        <span class="highlight">WhatsApp</span>.
    </p>

    <p>Terima kasih telah mendaftar 🙏</p>

    <a href="{{ url('/') }}" class="btn-home">Keluar</a>

    <!-- Area Login Dengan Animasi Panah -->
<div class="login-area">

    

    <div class="login-wrapper">
    <a href="/login" class="login-link">
        <h5>Login untuk melihat riwayat form</h5>
    </a>
</div>


    

</div>


    <div class="footer">
        © {{ date('Y') }} Sistem Rekrutmen
    </div>
</div>

</body>
</html>
