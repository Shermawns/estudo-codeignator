<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Digital Circus - O Espetáculo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Bungee&family=Courier+Prime:ital,wght@0,400;0,700;1,400&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --dc-red: #ff0000;
            --dc-blue: #0044ff;
            --dc-yellow: #ffdd00;
            --dc-purple: #8a2be2;
        }

        body {
            background-color: #1a1a1a;
            color: white;
            font-family: 'Courier Prime', monospace;
            overflow-x: hidden;
        }

        /* Fundo Xadrez Digital */
        .dc-header {
            background: 
                linear-gradient(45deg, #222 25%, transparent 25%), 
                linear-gradient(-45deg, #222 25%, transparent 25%),
                linear-gradient(45deg, transparent 75%, #222 75%),
                linear-gradient(-45deg, transparent 75%, #222 75%);
            background-size: 40px 40px;
            background-color: #111;
            border-bottom: 8px solid var(--dc-red);
            padding: 2rem 0;
            position: relative;
        }

        .dc-logo {
            font-family: 'Bungee', cursive;
            color: var(--dc-yellow);
            text-shadow: 4px 4px 0px var(--dc-red), -2px -2px 0px var(--dc-blue);
            font-size: 3rem;
            text-transform: uppercase;
            letter-spacing: 2px;
            transform: rotate(-2deg);
        }

        .navbar-dc {
            background: var(--dc-blue);
            border-top: 4px solid #000;
            border-bottom: 4px solid #000;
        }

        .nav-link {
            color: white !important;
            font-weight: bold;
            text-transform: uppercase;
            transition: all 0.3s;
            padding: 0.5rem 1.5rem !important;
        }

        .nav-link:hover {
            background-color: var(--dc-yellow);
            color: black !important;
            transform: skewX(-10deg);
        }

        /* Efeito de glitch sutil */
        .glitch-border {
            height: 10px;
            background: repeating-linear-gradient(
                90deg,
                var(--dc-red),
                var(--dc-red) 20px,
                var(--dc-blue) 20px,
                var(--dc-blue) 40px,
                var(--dc-yellow) 40px,
                var(--dc-yellow) 60px
            );
        }
    </style>
</head>
<body>

<header class="dc-header text-center">
    <div class="container">
        <h1 class="dc-logo">The Amazing Digital Circus</h1>
        <p class="text-white">"Ninguém nunca sai, então aproveite o show!"</p>
    </div>
</header>

<div class="glitch-border"></div>

<nav class="navbar navbar-expand-lg navbar-dc p-0">
    <div class="container">
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
    </div>
</nav>

<main class="container my-5">