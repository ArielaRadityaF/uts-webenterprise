<!-- Ariela Raditya Fadlur Rahman -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UTS Enterprise - Soal 1</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #222;
        }
        .frame {
            border: 2px solid #fff;
            text-align: center;
            padding: 20px;
            font-weight: bold;
            color: #000;
        }
        .first {
            background-color: #ff8c42;
            color: #fff;
        }
        .second, .third {
            background-color: #ffe0d1;
        }

        .fourth, .fifth, .sixth {
            background-color: #f7f3f3ff;
        }
        .blink {
            animation: blink 1s infinite;
        }

        .fifth-text{
            animation: blink 1s infinite
        }
        @keyframes blink {
            0% {opacity: 1;}
            50% {opacity: 0;}
            100% {opacity: 1;}
        }
        .scroll-text {
            max-height: 120px;      
            overflow-y: auto;      
            overflow-x: hidden;    
            background-color: #f7f3f3ff; 
            padding: 10px;          
            border-radius: 10px;    
        }


        ul {
            text-align: left;
            margin: 0 auto;
            display: inline-block;
        }
        a {
            color: #000;
            text-decoration: none;
        }
        a:hover {
            text-decoration: underline;
        }
        /* Tombol Next */
        .next-btn {
            display: flex;
            justify-content: center;
            margin-top: 30px;
        }
    </style>
</head>
<body class="container my-4">

    <div class="row mb-2">
        <div class="col-12 frame first">
            <h5>First Frame: Name and Address</h5>
            <p>Ariela Raditya Fadlur Rahman<br>
            41523010179 Example Street<br>
            Jakarta, Indonesia</p>
        </div>
    </div>

    <div class="row mb-2">
        <div class="col-md-6 frame second">
            <h5>Second Frame</h5>
            <p>Bulleted list of qualifications:</p>
            <ul>
                <li>Bachelor of Computer Science</li>
                <li>Fluent in HTML, CSS, and JavaScript</li>
                <li>Experienced with Laravel Framework</li>
                <li>Strong problem-solving skills</li>
            </ul>
        </div>
        <div class="col-md-6 frame third">
            <h5>Third Frame</h5>
            <p>Links to favourite sites:</p>
            <ul>
                <li><a href="https://www.google.com" target="_blank">Google</a></li>
                <li><a href="https://www.youtube.com" target="_blank">YouTube</a></li>
                <li><a href="https://www.github.com" target="_blank">GitHub</a></li>
                <li><a href="https://www.laravel.com" target="_blank">Laravel</a></li>
            </ul>
        </div>
    </div>

    <div class="row">
        <div class="col-md-4 frame fourth">
            <h5>Fourth Frame</h5>
            <p>Scrolling message:</p>
            <div class="scroll-text"><span>Lorem ipsum dolor sit amet consectetur adipisicing elit. Laboriosam quidem impedit voluptates fugiat. Tempore numquam assumenda repudiandae? Incidunt eaque velit, pariatur saepe dicta, amet, dolores debitis expedita suscipit iste aut.</span></div>
        </div>

        <div class="col-md-4 frame fifth">
            <h5>Fifth Frame</h5>
            <p>Blinking reminders:</p>
            <div class="fifth-text">
            <ul>
                <li>Submit your project on time!</li>
                <li>Backup your data regularly!</li>
                <li>Stay hydrated</li>
            </ul>
            </div>
        </div>

        <div class="col-md-4 frame sixth">
            <h5>Sixth Frame</h5>
            <p>Image:</p>
            <img src="{{ asset('images/flo1.jpg') }}" class="img-fluid rounded" alt="Sample Image">
        </div>
    </div>

    <div class="next-btn">
        <a href="{{ url('/uts2') }}" class="btn btn-warning btn-lg">Next Page ➜</a>
    </div>

</body>
</html>
