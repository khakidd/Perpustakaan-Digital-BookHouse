<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BookHouse Dashboard</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        /* --- CUSTOM MODERN CSS --- */
        :root {
            --primary-color: #4e73df;
            --secondary-color: #858796;
            --bg-color: #f8f9fc;
            --sidebar-width: 250px;
            --card-radius: 15px;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: var(--bg-color);
            color: #5a5c69;
            overflow-x: hidden;
        }

        /* Wrapper untuk Layout Sidebar + Content */
        .wrapper {
            display: flex;
            width: 100%;
            align-items: stretch;
        }

        /* Sidebar Modern */
        #sidebar {
            min-width: var(--sidebar-width);
            max-width: var(--sidebar-width);
            background: #fff;
            color: #333;
            min-height: 100vh;
            border-right: 1px solid #e3e6f0;
            transition: all 0.3s;
            position: fixed;
            z-index: 1000;
        }

        #sidebar .sidebar-header {
            padding: 20px;
            background: #fff;
            border-bottom: 1px solid #f0f0f0;
        }

        #sidebar ul.components {
            padding: 20px 0;
        }

        #sidebar ul li a {
            padding: 15px 25px;
            font-size: 0.95rem;
            display: block;
            color: #6e707e;
            text-decoration: none;
            transition: 0.3s;
            font-weight: 500;
            border-left: 4px solid transparent;
        }

        #sidebar ul li a:hover, #sidebar ul li a.active {
            color: var(--primary-color);
            background: #f8f9fc;
            border-left: 4px solid var(--primary-color);
        }

        /* Konten Utama */
        #content {
            width: 100%;
            margin-left: var(--sidebar-width); /* Geser konten ke kanan */
            padding: 30px;
            min-height: 100vh;
        }

        /* Card Modern */
        .card-modern {
            border: none;
            border-radius: var(--card-radius);
            box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.1);
            transition: transform 0.2s;
            background: #fff;
            overflow: hidden;
        }

        .card-modern:hover {
            transform: translateY(-5px);
        }

        .card-header-modern {
            background-color: #fff;
            border-bottom: 1px solid #f0f0f0;
            padding: 20px 25px;
            font-weight: 700;
            color: var(--primary-color);
        }

        /* Search Bar Besar */
        .search-modern {
            border-radius: 50px;
            padding: 12px 25px;
            border: 1px solid #e3e6f0;
            background: #fff;
            box-shadow: 0 5px 10px rgba(0,0,0,0.03);
        }
        .search-modern:focus {
            box-shadow: 0 0 0 0.2rem rgba(78, 115, 223, 0.25);
            border-color: var(--primary-color);
        }

        /* Badge Status */
        .badge-modern {
            padding: 8px 12px;
            border-radius: 30px;
            font-weight: 500;
            font-size: 0.75rem;
        }

        /* Responsif untuk HP */
        @media (max-width: 768px) {
            #sidebar { margin-left: -250px; }
            #sidebar.active { margin-left: 0; }
            #content { margin-left: 0; }
        }
    </style>
</head>
<body>