<style>
@import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap');

*{
    font-family: 'Poppins', sans-serif;
}

body{
    background: linear-gradient(135deg,#003092,#FC4100);
    min-height:100vh;
    display:flex;
    align-items:center;
    justify-content:center;
}

/* CARD LOGIN */
.login-container{
    background: rgba(255,255,255,0.9);
    backdrop-filter: blur(10px);
    border-radius:15px;
    box-shadow:0 15px 40px rgba(0,0,0,0.2);
    padding:40px;
    width:100%;
    max-width:420px;
}

/* HEADER */
.login-header{
    text-align:center;
    margin-bottom:30px;
}

.login-header h1{
    font-weight:600;
    color:#003092;
    margin-bottom:5px;
}

.login-header p{
    color:#777;
    font-size:14px;
}

/* INPUT */
.form-control{
    padding:12px 15px;
    border-radius:8px;
    border:1px solid #ddd;
    transition:all .2s;
}

.form-control:focus{
    border-color:#FC4100;
    box-shadow:0 0 0 0.15rem rgba(252,65,0,0.2);
}

/* BUTTON */
.btn-login{
    width:100%;
    padding:12px;
    border:none;
    border-radius:8px;
    background:#FC4100;
    color:white;
    font-weight:500;
    transition:0.3s;
}

.btn-login:hover{
    background:#e73b00;
    transform:translateY(-2px);
}

/* ERROR */
.error-message{
    background:#ffe6e6;
    color:#c00000;
    padding:10px;
    border-radius:6px;
    margin-bottom:15px;
    font-size:14px;
    text-align:center;
}
</style>