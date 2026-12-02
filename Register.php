<?php
include 'db.php';
if($_SERVER['REQUEST_METHOD']==='POST'){
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $mobile = $_POST['mobile'];
    $date = $_POST['date'];
    $food_preference = $_POST['food_preference'];
    $city = $_POST['city'];
    $Address = $_POST['Address'];

    $sql = $conn->prepare('insert into users(name, email, password , mobile , date , food_prefere , city , Address) values (?,?,?,?,?,?,?,?)');
    $sql->bind_param('sssiisss', $name, $email, $password , $mobile , $date , $food_preference , $city , $Address);
    if($sql->execute()){
        header('Location:login.php');
    }
}
?>

<!doctype html>
<html lang="en" data-bs-theme="light">
    <head>
        <title>
            
        </title>
        <!-- Required meta tags -->
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1" />

        <!-- Bootstrap CSS v5.3.8 -->
        <link
            href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
            rel="stylesheet"
            integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB"
            crossorigin="anonymous"
        />
    </head>

    <body>
        <header>
            <!-- place navbar here -->
        </header>
        <main>
            <form action ="" method="POST">

            <div
                class="container"
            >
           

            <div
                class="container col-5 p-4 text-center"

              
            >

               <h3>Registration Page</h3>   
                <div class="mb-3">
                    <label for="" class="form-label">Name</label>
                    <input
                        type="text"
                        class="form-control"
                        name="name"
                        id=""
                        aria-describedby="helpId"
                        placeholder=""
                    />
                </div>

                   <div class="mb-3">
                    <label for="" class="form-label">Email</label>
                    <input
                        type="email"
                        class="form-control"
                        name="email"
                        id=""
                        aria-describedby="helpId"
                        placeholder=""
                    />
                </div>

                   <div class="mb-3">
                    <label for="" class="form-label">Password</label>
                    <input
                        type="password"
                        class="form-control"
                        name="password"
                        id=""
                        aria-describedby="helpId"
                        placeholder=""
                    />
                </div>

                   <div class="mb-3">
                    <label for="" class="form-label">Mobile number</label>
                    <input
                        type="number"
                        class="form-control"
                        name="mobile"
                        id=""
                        aria-describedby="helpId"
                        placeholder=""
                    />
                </div>

                   <div class="mb-3">
                    <label for="" class="form-label">Date of Birth</label>
                    <input
                        type="text"
                        class="form-control"
                        name="date"
                        id=""
                        aria-describedby="helpId"
                        placeholder=""
                    />
                </div>

                <div class="mb-3">
                    <label for="" class="form-label">Food Perference</label>
                    <select
                        class="form-select form-select-lg"
                        name="food_perference"
                        id=""
                    >
                        <option selected>Select one</option>
                        <option value="">veg</option>
                        <option value="">non-veg</option>
                    </select>
                </div>
                

                <div class="mb-3">
                    <label for="" class="form-label">City</label>
                    <select
                        class="form-select form-select-lg"
                        name="city"
                        id=""
                    >
                        <option selected>Select one</option>
                        <option value="">Mumbai</option>
                        <option value="">Pune</option>
                        <option value="">Nashik</option>
                    </select>
                </div>
                

                   <div class="mb-3">
                    <label for="" class="form-label">Address</label>
                    <input
                        type="text"
                        class="form-control"
                        name="Address"
                        id=""
                        aria-describedby="helpId"
                        placeholder=""
                    />
             
                
            </div>

            <button
                type="Subimt"
                class="btn btn-primary"
            >
                Submit
            </button>
            
            




            </div>
            





</form>


        </main>
        <footer>
            <!-- place footer here -->
        </footer>
        <!-- Bootstrap JavaScript Bundle (includes Popper) -->
        <script
            src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
            integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
            crossorigin="anonymous"
        ></script>
    </body>
</html>
