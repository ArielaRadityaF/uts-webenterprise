<!-- Ariela Raditya Fadlur Rahman
41523010179 -->

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Soal Essay: Document Object Model</title>
    
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="{{ asset('js/dom.js') }}"></script>
    <style>
        .next-btn {
            display: flex;
            justify-content: center;
            margin-top: 30px;
        }
    </style>
</head>

<body id="bd">
    <h1>Soal Essay: Document Object Model</h1>

    <div>
        <img id="img1" src="{{ asset('images/flo1.jpg') }}" alt="Flower 1">
        <img id="img2" src="{{ asset('images/flo2.jpg') }}" alt="Flower 2">
        <img id="img3" src="{{ asset('images/flo3.jpg') }}" alt="Flower 3">
    </div>

    <div>
        <p id="text1">
            Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod tempor incididunt ut labore
            et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut
            aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum
            dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui
            officia deserunt mollit anim id est laborum.
        </p>
    </div>

    <form action="#">
        <input type="button" id="chtext" value="Change Text Color">
        <input type="button" id="bccol" value="Change Background Color">
    </form>

    <div id="basket" style="border: 2px solid black; padding: 10px; margin-top: 15px;">
        <p id="basketstat">The flower basket currently contains 0 flowers.</p>
    </div>

    <div class="next-btn">
        <a href="{{ url('/uts1') }}" class="btn btn-warning btn-lg">Next Page ➜</a>
    </div>

</body>
</html>
