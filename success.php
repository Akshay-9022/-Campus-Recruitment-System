<!DOCTYPE html>
<html>
<head>
    <title>Application Success</title>

    <style>
        body {
            margin: 0;
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #11998e, #38ef7d);
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }

        /* Success Message */
        .success-box {
            text-align: center;
            color: white;
            animation: fadeIn 1s ease-in-out;
        }

        .success-box h1 {
            font-size: 40px;
            margin-bottom: 10px;
        }

        .success-box p {
            font-size: 18px;
            opacity: 0.9;
        }

        /* Buttons */
        .btn {
            position: fixed;
            padding: 12px 22px;
            border-radius: 30px;
            text-decoration: none;
            color: white;
            font-weight: bold;
            transition: 0.3s;
        }

        /* Left Button */
        .left-btn {
            left: 30px;
            bottom: 30px;
            background: linear-gradient(45deg, #ff416c, #ff4b2b);
        }

        /* Right Button */
        .right-btn {
            right: 30px;
            bottom: 30px;
            background: linear-gradient(45deg, #36d1dc, #5b86e5);
        }

        .btn:hover {
            transform: scale(1.1);
        }

        /* Animation */
        @keyframes fadeIn {
            from {opacity: 0; transform: translateY(20px);}
            to {opacity: 1; transform: translateY(0);}
        }

        /* Tick Animation */
        .tick {
            font-size: 60px;
            animation: pop 0.6s ease;
        }

        @keyframes pop {
            0% {transform: scale(0);}
            100% {transform: scale(1);}
        }

    </style>
</head>

<body>

<div class="success-box">
    <div class="tick">✅</div>
    <h1>Application Submitted!</h1>
    <p>Your application has been successfully sent 🚀</p>
</div>

<!-- Buttons -->
<a href="companies.php" class="btn left-btn">🏢 View Jobs</a>
<a href="apply_history.php" class="btn right-btn">📄 View History</a>

</body>
</html>