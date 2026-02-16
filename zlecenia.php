<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Remonty</title>
    <link rel="stylesheet" href="styl.css">
</head>
<body>
    <header> 
    <h1>
        Malowanie i gipsowanie
    </h1>
    </header>
    <main>
        <nav id="gora">
            <a href="kontakt.html">Kontakt</a>
            <a href="https://remonty.pl" target="_blank">Partnerzy</a>
        </nav>
        <section id="lewy">
            <h2>Dla klientów</h2>
            <form action="zlecenia.php" method="post">
            <label for="x">Ilu co najmniej pracowników potrzebujesz</label>
            <br>
            <input type="number" id="x">
            <button type="submit">szukaj firm</button>
            </form>
             <!-- tutaj skrypt 1 -->
        </section>
        <section id="srodek">
            <h2>Dla wykonawców</h2>
            <form method="post" action="zlecenia.php"></form>
            
                <select>
                    <!--skrypt  -->
                </select>
            <br>
                <input type="radio" name="wykonanie" id="malowanie" checked>
            <label for="malowanie">Malowanie</label>
            <br>
                <input type="radio" name="wykonanie" id="gipsowanie">
                <label for="gipsowanie">Gipsowanie</label>
                <br>
                <input type="submit" value="Szukaj klientów">
            
            

        </section>
        <section id="prawy">
            <img src="tapeta_lewa.png" alt="usługi" id="zdj">
            <img src="tapeta_prawa.png" alt="usługi" id="zdj">
            <img src="tapeta_lewa.png" alt="usługi" id="zdj">
        </section>
    </main>
    <footer>
        <p>stronę wykonał: </p>
    </footer>
</body>
</html>
