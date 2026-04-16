<?php
// CONNESSIONE
$conn = new mysqli("localhost", "root", "", "GestioneBiblioteca");
if ($conn->connect_error) {
    die("Errore connessione: " . $conn->connect_error);
}

// INSERIMENTO LIBRO
if(isset($_POST['add_libro'])){
    $titolo = $_POST['titolo'];
    $anno = $_POST['anno'];
    $isbn = $_POST['isbn'];
    $autore = $_POST['autore'];

    $conn->query("INSERT INTO Libri (titolo, anno_pubblicazione, isbn, id_autore)
                  VALUES ('$titolo','$anno','$isbn','$autore')");
}

// INSERIMENTO PRESTITO
if(isset($_POST['add_prestito'])){
    $libro = $_POST['libro'];
    $utente = $_POST['utente'];
    $fine = $_POST['fine'];
    $oggi = date("Y-m-d");

    $conn->query("INSERT INTO Prestiti (id_libro, id_utente, data_inizio, data_fine_prevista)
                  VALUES ('$libro','$utente','$oggi','$fine')");
}

// RESTITUZIONE
if(isset($_GET['restituisci'])){
    $id = $_GET['restituisci'];
    $conn->query("UPDATE Prestiti SET restituito = 1 WHERE id_prestito = $id");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Biblioteca</title>
</head>
<body>

<h1>Gestione Biblioteca</h1>

<!-- ===================== LIBRO ===================== -->
<h2>Inserisci nuovo libro</h2>
<form method="POST">
    Titolo: <input type="text" name="titolo" required><br>
    Anno: <input type="number" name="anno"><br>
    ISBN: <input type="text" name="isbn"><br>

    Autore:
    <select name="autore">
        <?php
        $res = $conn->query("SELECT * FROM Autori");
        while($r = $res->fetch_assoc()){
            echo "<option value='{$r['id_autore']}'>
                  {$r['nome']} {$r['cognome']}
                  </option>";
        }
        ?>
    </select><br>

    <button type="submit" name="add_libro">Salva Libro</button>
</form>

<hr>

<!-- ===================== PRESTITO ===================== -->
<h2>Inserisci prestito</h2>
<form method="POST">

    Libro:
    <select name="libro">
        <?php
        $res = $conn->query("SELECT * FROM Libri");
        while($r = $res->fetch_assoc()){
            echo "<option value='{$r['id_libro']}'>{$r['titolo']}</option>";
        }
        ?>
    </select><br>

    Utente:
    <select name="utente">
        <?php
        $res = $conn->query("SELECT * FROM Utenti");
        while($r = $res->fetch_assoc()){
            echo "<option value='{$r['id_utente']}'>
                  {$r['nome']} {$r['cognome']}
                  </option>";
        }
        ?>
    </select><br>

    Data fine prevista:
    <input type="date" name="fine"><br>

    <button type="submit" name="add_prestito">Registra Prestito</button>
</form>

<hr>

<!-- ===================== VISUALIZZA ===================== -->
<h2>Prestiti per utente</h2>

<form method="GET">
    <select name="utente">
        <?php
        $res = $conn->query("SELECT * FROM Utenti");
        while($r = $res->fetch_assoc()){
            echo "<option value='{$r['id_utente']}'>
                  {$r['nome']} {$r['cognome']}
                  </option>";
        }
        ?>
    </select>
    <button type="submit">Mostra</button>
</form>

<?php
if(isset($_GET['utente'])){
    $utente = $_GET['utente'];

    $sql = "SELECT Prestiti.*, Libri.titolo
            FROM Prestiti
            JOIN Libri ON Prestiti.id_libro = Libri.id_libro
            WHERE Prestiti.id_utente = $utente";

    $res = $conn->query($sql);

    echo "<h3>Lista prestiti</h3>";

    while($r = $res->fetch_assoc()){
        echo "<div>";
        echo $r['titolo'] . " - ";

        if($r['restituito']){
            echo "Restituito";
        } else {
            echo "<a href='?restituisci={$r['id_prestito']}'>Restituisci</a>";
        }

        echo "</div>";
    }
}
?>

</body>
</html>