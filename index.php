<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>School Document Request System</title>

<link rel="stylesheet" href="student.css">

<style>
.index-page{
    min-height:100vh;

    display:flex;
    justify-content:center;
    align-items:center;

    background:linear-gradient(
        135deg,
        #0f172a,
        #1e3a8a,
        #22c55e
    );

    padding:20px;
}

.choice-card{
    background:#fff;
    width:100%;
    max-width:700px;

    border-radius:25px;
    padding:50px;

    text-align:center;

    box-shadow:
    0 15px 40px rgba(0,0,0,.20);
}

.choice-logo{
    width:120px;
    margin-bottom:20px;
}

.choice-card h1{
    color:#0f172a;
    font-size:38px;
    margin-bottom:10px;
}

.choice-card p{
    color:#64748b;
    margin-bottom:35px;
}

.choice-buttons{
    display:flex;
    justify-content:center;
    gap:25px;
    flex-wrap:wrap;
}

.portal-btn{
    width:250px;

    text-decoration:none;

    padding:20px;

    border-radius:15px;

    color:white;
    font-size:18px;
    font-weight:700;

    transition:.3s ease;
}

.student-btn{
    background:#32CD32;
}

.student-btn:hover{
    background:#28a428;
    transform:translateY(-3px);
}

.admin-btn{
    background:#0f172a;
}

.admin-btn:hover{
    background:#1e293b;
    transform:translateY(-3px);
}

.portal-icon{
    display:block;
    font-size:50px;
    margin-bottom:10px;
}

@media(max-width:768px){

    .choice-card{
        padding:30px;
    }

    .choice-card h1{
        font-size:28px;
    }

    .portal-btn{
        width:100%;
    }
}
</style>

</head>

<body>

<div class="index-page">

    <div class="choice-card">

        <img src="logo.png" alt="Logo" class="choice-logo">

        <h1>School Document Request System</h1>

        <p>
            Select your portal to continue
        </p>

        <div class="choice-buttons">

            <a href="studentlogin.php" class="portal-btn student-btn">
                <span class="portal-icon">🎓</span>
                Student Portal
            </a>

            <a href="adminlogin.php" class="portal-btn admin-btn">
                <span class="portal-icon">🛠️</span>
                Admin Portal
            </a>

        </div>

    </div>

</div>

</body>
</html>