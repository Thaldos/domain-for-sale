<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="utf-8">
    <title>Domain for sale</title>
    <meta name="description" content="Site dédié à la vente de la page Attal pour la présidentielle française 2032. Faites une offre pour attal2032.fr.">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0-alpha.6/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/3.5.2/animate.min.css">
    <link href="https://fonts.googleapis.com/css?family=Mukta+Mahee:300,700" rel="stylesheet">
    <link rel="stylesheet" href="https://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css" />
    <link rel="stylesheet" href="css/style.css" />
    <script src="https://www.google.com/recaptcha/api.js"></script>
</head>

<body>
    <script>
        function onSubmit(token) {
            document.getElementById("main-offer-form").submit();
        }
    </script>
    <section class="bg-alt hero p-0">
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-6 bg-faded text-center col-fixed">
                    <div class="vMiddle">
                        <h1 class="pt-4 h2">
                            <span class="text-green"><?php echo $_SERVER['HTTP_HOST']; ?></span>
                            <small class="pb-2">est à vendre</small>
                        </h1>
                        <p class="pt-1">
                            Merci de nous adresser votre offre via le formulaire.
                        </p>
                        <div class="pt-5">
                            <label for="name">
                            </label>
                        </div>
                        <div class="row d-md-flex text-center justify-content-center text-primary action-icons">

                        </div>
                    </div>
                </div>
                <div class="col-sm-6 offset-sm-6">
                    <section class="bg-alt">
                        <div class="container">
                            <div class="row height-100">
                                <div class="col-sm-10 offset-sm-1 mt-2">
                                    <form id="main-offer-form" action="contact.php" method="post">
                                        <h2 class="text-primary">Intéressé par ce domaine ?</h2>
                                        <hr />
                                        <div class="form-group">
                                            <input type="hidden" name="g-recaptcha-response" id="g-recaptcha-response">
                                            <input
                                                type="text"
                                                name="name"
                                                id="name"
                                                class="form-control"
                                                placeholder="Nom complet (Obligatoire)">
                                        </div>
                                        <div class="row">
                                            <div class="col">
                                                <div class="form-group">
                                                    <input
                                                        type="email"
                                                        name="email"
                                                        class="form-control"
                                                        placeholder="E-mail (Obligatoire)">
                                                </div>
                                            </div>
                                            <div class="col">
                                                <div class="form-group">
                                                    <input
                                                        type="text"
                                                        name="phone"
                                                        class="form-control"
                                                        placeholder="Numéro de téléphone">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <input
                                                type="number"
                                                name="price"
                                                class="form-control"
                                                min="0"
                                                placeholder="Prix de l'offre ? (Obligatoire)">
                                        </div>
                                        <div class="form-group">
                                            <textarea name="comments" class="form-control" placeholder="Message (optionnel)"></textarea>
                                        </div>
                                        <div class="form-group">
                                            <button 
                                            type="submit" 
                                            class="btn text-white btn-lg bg-primary btn-block g-recaptcha" 
                                            data-sitekey="6LfOwegsAAAAAPct_yG5z1cJ5HW8-Udz7wUN4xQQ" 
                                            data-callback='onSubmit' 
                                            data-action='submit'>Faire une offre</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </section>
                </div>
            </div>
        </div>
    </section>
    <script src="js/jquery.min.js"></script>
</body>

</html>