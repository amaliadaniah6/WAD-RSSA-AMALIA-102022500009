<<<<<<< HEAD
<?php
$speakers = [
    [
        'id' => 1,
        'nama' => 'Aulia Nabila',
        'keahlian' => 'Digital Marketing',
        'institusi' => 'Telkom University',
        'email' => 'auliaap@gmail.com',
    ],
    [
        'id' => 2,
        'nama' => 'Jihan Putri',
        'keahlian' => 'Artificial Intelligence',
        'institusi' => 'Institut Teknologi Bandung',
        'email' => 'jihanputri@gmail.com',
    ],
    [
        'id' => 3,
        'nama' => 'Amalia lia',
        'keahlian' => 'Web Development',
        'institusi' => 'Universitas Padjadjaran',
        'email' => 'liaamalia@gmail.com',
    ],
]; 

?>

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title> </title>

    <style>

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            color: #333;
        }

    
        .navbar {
            background: #1f3b64;
            color: white;
            padding: 20px 50px;

            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .navbar h2 {
            font-size: 22px;
        }

        .navbar a {
            color: white;
            text-decoration: none;
            margin-left: 20px;
        }

        
        .container {
            width: 90%;
            max-width: 1200px;
            margin: 40px auto;
        }

        
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }

        .header h1 {
            color: #1f3b64;
            margin-bottom: 8px;
        }

        .header p {
            color: #777;
        }

    
        .btn {
            display: inline-block;
            padding: 10px 16px;
            border-radius: 6px;
            text-decoration: none;
            border: none;
            cursor: pointer;
        }

        .btn-primary {
            background: #1f4e79;
            color: white;
        }

        .btn-primary:hover {
            background: #163957;
        }

        .btn-warning {
            background: #f0ad4e;
            color: white;
        }

        .btn-danger {
            background: #dc3545;
            color: white;
        }


        .table-card {
            background: white;
            padding: 25px;
            border-radius: 10px;

            box-shadow:
                0 3px 10px rgba(0, 0, 0, 0.08);
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            background: #1f3b64;
            color: white;
            padding: 14px;
            text-align: left;
        }

        td {
            padding: 14px;
            border-bottom: 1px solid #ddd;
        }

        tr:hover {
            background: #f8f9fa;
        }

        .action {
            display: flex;
            gap: 5px;
        }

      
        footer {
            text-align: center;
            margin-top: 50px;
            padding: 20px;
            color: #777;
        }

    </style>

</head>


<body>

    <nav class="navbar">

        <h2>
            
        </h2>

        <div>

            <a href="index.php">
             
            </a>

            <a href="create.php">
                T
            </a>

        </div>

    </nav>

    <main class="container">

        <div class="header">

            <div>

                <h1>
                  
                </h1>

                <p>
                    
                </p>

            </div>


            <a
                href="create.php"
                class="btn btn-primary"
            >
                
            </a>

        </div>


     

        <div class="table-card">

            <table>

                <thead>

                    <tr>

                        <th>
                            
                        </th>

                        <th>
                            
                        </th>

                        <th>
                            
                        </th>

                        <th>
                            
                        </th>

                        <th>
                            
                        </th>

                        <th>
                            
                        </th>

                    </tr>

                </thead>


                <tbody>

                    <?php if (count($speakers) > 0): ?>

                        <?php foreach ($speakers as $index => $speaker): ?>

                            <tr>

                                <td>
                                    <?= $index + 1 ?>
                                </td>

                                <td>

                                    <strong>
                                        <?= htmlspecialchars($speaker['nama']) ?>
                                    </strong>

                                </td>

                                <td>
                                    <?= htmlspecialchars($speaker['keahlian']) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($speaker['institusi']) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($speaker['email']) ?>
                                </td>

                                <td>

                                    <div class="action">

                                        <a
                                            href="de?id=<?= $speaker['id'] ?>"
                                            class="btn btn-primary"
                                        >
                                           
                                        </a>


                                        <a
                                            href="edit.php?id=<?= $speaker['id'] ?>"
                                            class="btn btn-warning"
                                        >
                                         
                                        </a>


                                        <a
                                            href="delete.php?id=<?= $speaker['id'] ?>"
                                            class="btn btn-danger"
                                            onclick="return confirm('Yakin ingin menghapus data ini?')"
                                        >
                                           
                                        </a>

                                    </div>

                                </td>

                            </tr>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <tr>

                            <td
                                colspan="6"
                                style="text-align:center;"
                            >

                        

                            </td>

                        </tr>

                    <?php endif; ?>

                </tbody>

            </table>

        </div>

    </main>



    <footer>

        
        <br>

        

    </footer>

</body>

=======
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Sistem Event &amp; Workshop</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="container">
    <h1>Sistem Pengelolaan Event &amp; Workshop</h1>
    <p class="sub">Pilih modul</p>
    <a href="ModulA_Event/" class="btn">Event</a>
    <a href="ModulB_Speaker/" class="btn">Speaker</a>
    <a href="ModulC_Tiket/" class="btn">Tiket</a>
    <a href="ModulD_Peserta/" class="btn">Peserta</a>
  </div>
</body>
>>>>>>> 0ac26a80193b80a70e30b9d797cc2c6b61e01bab
</html>