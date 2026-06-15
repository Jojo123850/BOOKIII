<?php
session_start();
$message = "";

include 'header.php';
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (empty($_POST['nom']) || empty($_POST['password'])) {
        $message = "Tous les champs doivent être remplis.";
    } else {
        $nom = htmlspecialchars(trim($_POST["nom"]));
        $pwd = $_POST["password"];
        $utilisateurs = [
            "Alice" => password_hash("123456", PASSWORD_DEFAULT), 
            "Jojo"  => password_hash("789123", PASSWORD_DEFAULT),
        ];
        if (isset($utilisateurs[$nom]) && password_verify($pwd, $utilisateurs[$nom])) {
            $_SESSION['nom'] = $nom;
            header("Location: bienvenue.php");
            exit();
        } else {
            $message = "Identifiant ou mot de passe incorrect";
        }
    }
}
?>


<main>
        <form method="post" class="formulaire">
     <h2>Bonjour ! </h2>
    <div>
        <h3>Nom</h3>
        <input type="text" name="nom" placeholder="Votre nom">
    </div>
   
    <div>
        <h3>Mot de passe</h3>
        <input type="password" name="password" placeholder="Votre mot de passe">
    </div>

     <button class="bouton" type="submit">Se connecter</button>
     


        </form>

         <?php  
            if (!empty($message)){
            echo  $message ;
        }
        ?>
<!-- PAGE -->
        <section id="findhebergement">
            <h1>Trouvez votre hébergement pour des vacances de rêve</h1>
            <p>En plein centre ville ou en pleine nature</p>

            <form action="POST">
                <i class="fa-solid fa-location-dot"></i>
                <input id="searchCity" type="text" placeholder="Marseille, France">
                <input id="search" type="submit" value="Rechercher">
                <button id="displayOnMobile"><i class="fa-sharp fa-solid fa-magnifying-glass"></i></button>
            </form>

            <div>
                <h3>Filtres</h3>
                <ul id="filters">
                    <li><a href="#"><i class="fa-solid fa-money-bill-1-wave"></i> Économique</a></li>
                    <li><a href=""><i class="fa-solid fa-person"></i> Familial</a></li>
                    <li><a href=""><i class="fa-solid fa-heart"></i> Romantique</a></li>
                    <li><a href=""><i class="fa-solid fa-dog"></i> Animaux autorisés</a></li>
                </ul>
            </div>
            

            <p id="findHebergement"><i class="fa-solid fa-info"></i> Plus de 500 logements sont disponibles dans cette ville</p>
        </section>

        <section id="hebergementAndPopulaire">
            <div id="hebergements">
                <h2>Hébergement à Marseille</h2>

                <div>

<?php
 require 'data/hebergement.php'; 
 ?>


<?php
foreach($hebergements as $id =>$value):
?>
<article>
        <a href="single_hebergement.php?id=<?= $id ?>">
            <img src="<?=$value["img"]?>" alt="<?= $value["title"] ?>">
            <div class="infozone">
                <h3><?= $value["title"]?></h3>
                <p><?= $value["descr"]?></p>

                <?php
                    if(isset($value["rating"])){
                        echo '<div class="rating">';
                        for($i = 1; $i <= 5; $i++):
                            if($i <= $value["rating"]){
                                    echo '<i class="fa-solid fa-star"></i>';

                            } else{
                                echo '<i class="fa-solid fa-star empty"></i>';
                            }
                        endfor;
                        echo '</div>';    

                    }
                ?>
            </div>
        </a>
    </article>
<?php
    endforeach;
?>
<a href="#">Afficher plus</a>
</div>
</div>


<aside>
    <div>
        <h2>Les plus populaires</h2>
        <i class="fa-solid fa-chart-line"></i>
    </div>

    <div id="aside_card">    
        <?php 
        $count = 0;
        foreach ($hebergements as $id => $value): 
        if (!isset($value["rating"]) || $value["rating"] < 4) continue;
        if ($count >=3) break;
        $count ++;    
            ?>

            <article>
                <a href="single_hebergement.php?id=<?= $id ?>">
                    <img src="<?= $value["img"] ?>" alt="<?= $value["title"] ?>">
                    <div class="infozone">
                        <div>
                            <h3><?= $value["title"] ?></h3>
                            <p><?= $value["descr"] ?></p>
                        </div>
                        <div class="rating">
                            <?php for ($i = 1; $i <= 5; $i++): ?>
                                <?php if ($i <= $value["rating"]): ?>
                                    <i class="fa-solid fa-star"></i>
                                <?php else: ?>
                                    <i class="fa-solid fa-star empty"></i>
                                <?php endif; ?>
                            <?php endfor; ?>
                        </div>
                    </div>
                </a>
            </article>
        <?php endforeach; ?>
    </div>
</aside>
</section>


<?php
 require 'data/activite.php'; 
 ?>

        <section id="activites">
            <h2>Activités à Marseille</h2>
            <div>
                <?php
                foreach($activites as $id =>$value):
                ?>
               <a href="single_activite.php?id=<?= $id ?>">
                    <figure>
                      <img src="<?=$value["img"]?>" alt="<?= $value["title"] ?>">
                       <figcaption><?= $value["title"] ?></figcaption>
                    </figure>
                </a>
                    <?php
                    endforeach;
                    ?>
            </div>
   
        </section>
    </main>

<!-- HEADER -->


    <!-- FOOTER -->
<?php include 'footer.php';?>