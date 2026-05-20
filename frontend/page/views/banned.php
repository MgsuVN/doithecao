<link href="https://fonts.googleapis.com/css?family=Noto+Sans:400,700" rel="stylesheet">
<style>
body {
    font-family: 'Noto Sans', sans-serif;
    color: #616161
        /*#757575*/
    ;
    background-color: #eeeeee;
}

.container {
    margin: auto;
    max-width: 1024px;
    width: 100%;
    height: 100%;
    text-align: center;
    position: relative;
}

.box {
    width: auto;
    height: 500px;
    background: #fff;
    margin-top: 50px;
    margin-left: 100px;
    margin-right: 100px;
    border-radius: 5px;
    box-shadow: 6px 18px 18px rgba(0, 0, 0, 0.08), -6px 18px 18px rgba(0, 0, 0, 0.08);
}

.animation {
    margin-top: 20%;
    display: inline-block;
    margin-bottom: 5%;
}

h1 {
    font-size: 32px;
    font-weight: 400;
    text-transform: uppercase;
    margin: 0;
}

p {
    font-size: 16px;
    font-weight: 700;
    margin: 0;
}

a {
    color: #f6921e;
    font-weight: bold;
    text-decoration: none;
    margin-left: 5px;
}
@keyframes spin-one {
    0% {
        -webkit-transform: rotate(0deg);
        transform: rotate(0deg);
    }

    100% {
        -webkit-transform: rotate(-359deg);
        transform: rotate(-359deg);
    }
}

.spin-one {
    -webkit-animation: spin-one 1.5s infinite linear;
    animation: spin-one 1.5s infinite linear;
}

@keyframes spin-two {
    0% {
        -webkit-transform: rotate(0deg);
        transform: rotate(0deg);
    }

    100% {
        -webkit-transform: rotate(-359deg);
        transform: rotate(359deg);
    }
}

.spin-two {
    -webkit-animation: spin-two 2s infinite linear;
    animation: spin-two 2s infinite linear;
}
</style>


<div class="container">
    <div class="box">
        <div class="animation">
            <div class="one spin-one"></div>
            <div class="two spin-two"></div>
            <div class="three spin-one"></div>
        </div>
        <h1>Tài khoản của bạn bị khóa</h1>
        <p> Lý do: <?=$getUser['failed_reason'] ?? '';?><br> Vui lòng liên hệ admin nếu đây là 1 sự nhầm lẫn.</p>
    </div>
</div>