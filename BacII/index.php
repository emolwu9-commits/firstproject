<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BacII Grading System</title>
</head>
<style>
        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            background-color: #f4f6f9;
            color: #333;
            margin: 0;
            padding: 60px 20px;
            text-align: center;
        }

        h1 {
            color: #2c3e50;
            margin-bottom: 40px;
            font-size: 2rem;
        }

        button {
            display: block;
            width: 100%;
            max-width: 320px;
            margin: 15px auto;
            padding: 16px 24px;
            font-size: 1.1rem;
            font-weight: 600;
            color: white;
            background-color: #3209c6;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            transition: all 0.2s ease-in-out;
        }

        button:hover {
            background-color: #2980b9;
            transform: translateY(-2px);
            box-shadow: 0 6px 12px rgba(0, 0, 0, 0.15);
        }

        button:active {
            transform: translateY(0);
        }

        button:nth-of-type(2) {
            background-color: #d70a82;
        }

        button:nth-of-type(2):hover {
            background-color: #27ae60;
        }
    </style>
<body>
    <h1>Wellcome to BacII Grading system</h1>
    <button onclick="window.location.href='pracctise6.php'">Science Class</button>
    <button onclick="window.location.href='pratise7.php'">Social Science Class</button>
</body>
</html>