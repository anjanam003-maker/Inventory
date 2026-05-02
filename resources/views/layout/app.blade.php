<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title')</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f0f2f5;
            padding: 20px;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f4f6f8;
        }

        .header {
            background: #dad7d7;
            width: 100%;
            padding: 0 2rem;
            height: 70px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .header h2 {
            color: white;
            margin: 0;
            font-size: 26px;
        }

        .header a {
            background: white;
            color: #ede8e8;
            padding: 10px 18px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: bold;
        }
        .page-wrapper {
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 30px;
        }


        .form-group {
            margin-bottom: 18px;
        }

    
        label {
            display: block;
            margin-bottom: 7px;
            font-weight: 600;
            color: #333;
        }

        input {
            width: 100%;
            padding: 12px 14px;
            border: 1px solid #ccc;
            border-radius: 8px;
            font-size: 15px;
            box-sizing: border-box;
        }

        input:focus {
            outline: none;
            border-color: #4f46e5;
        }

        button {
            width: 30%;
            padding: 12px;
            background: #1e0ff0;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
        }

        button:hover {
            background: #4338ca;
        }
        .container {
            margin: 0 auto;
            padding: 30px;
            border-radius: 10px;

        }

        label {
            display: block;
            margin-bottom: 5px;
            font-size: 14px;
            font-weight: bold;
            color: #000000;
        }

        input[type="text"],
        input[type="email"] {
            width: 100%;
            padding: 9px 12px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-size: 14px;
            box-sizing: border-box;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        thead th {
            padding: 12px 15px;
            text-align: left;
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        tbody tr {
            border-bottom: 1px solid #e0e0e0;
            transition: background 0.2s;
        }

        
        tbody td {
            padding: 12px 15px;
            font-size: 14px;
            color: #333;
        }
        .top-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }
         .search-box{
            display: flex;
            gap: 10px;
            align-items: center;
            border: 1px solid #ccc;
            padding: 10px;
            width: fit-content;
            background: #f9f9f9;
        }

        .search-box input{
            padding: 8px;
        }

        .search-box select{
            padding: 8px;
        }

        .search-box button{
            padding: 8px 12px;
        }

        @yield('styles')  
    </style>
</head>
<body>
    <div class="header">
        <h2>Inventory and Billing</h2>
    </div>
    <h1>Inventory and Billing</h1>

    @yield('content')


</body>
</html>
