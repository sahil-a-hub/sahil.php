<?php
include 'db.php';
if(isset($_GET['id'])){
    $id = $_GET['id'];
    $sql = $conn->prepare('select * from menu');
    $sql->bind_param('i', $id);
    $sql->execute();
    $sql->bind_result();
    $sql->fetch();
    $sql->close();
}

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $id = $_POST['id'];
    $dish_name = $_POST['dish_name'];
    $category = $_POST['category'];
    $food_type = $_POST['food_type'];
    $price = $_POST['price'];
    $availble = $_POST['availble'];
    $desciption = $_POST['desciption'];
    $sql = $conn->prepare('update menu set dish_name=?, category=?, food_type=?, price=?, availble=?, desciption=?, where id=?');
    $sql->bind_param('sssiss', $dish_name, $category , $food_type , $price , $availble , $desciption  );
    if($sql->execute()){
        header('Location:dashboard.php');
    }
}
?>
<!doctype html>
<html lang="en" data-bs-theme="light">
    <head>
        <title>Title</title>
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
            <h3 class="text-center p-4">Edit Employees</h3>
            <div
                class="container col-5 p-4 border rounded shadow"
            >
                <form action="" method="POST">
                    <input type="hidden" name="id" value="<?= $id ?>" />
                    <div class="mb-3">
                        <label for="" class="form-label">Dish Name</label>
                        <input
                            type="text"
                            class="form-control"
                            name="dish_name"
                            id=""
                            value="<?= $dish_name?>"
                            aria-describedby="helpId"
                            placeholder=""
                        />
                    </div>
                    <div class="mb-3">
                        <label for="" class="form-label">category</label>
                        <input
                            type="taxt"
                            class="form-control"
                            name="category"
                            id=""
                            value="<?= $category?>"
                            aria-describedby="helpId"
                            placeholder=""
                        />
                    </div>
                    <div class="mb-3">
                        <label for="" class="form-label">food_type</label>
                        <input
                            type="text"
                            class="form-control"
                            name="food_type"
                            id=""
                            value="<?= $food_type?>"
                            aria-describedby="helpId"
                            placeholder=""
                        />
                    </div>
                    <div class="mb-3">
                        <label for="" class="form-label">price</label>
                        <input
                            type="text"
                            class="form-control"
                            name="number"
                            id=""
                            value="<?= $price?>"
                            aria-describedby="helpId"
                            placeholder=""
                        />
                    </div>
                 
                    <div class="mb-3">
                        <label for="" class="form-label">availble</label>
                        <input
                            type="text"
                            class="form-control"
                            name="availble"
                            id=""
                            value="<?= $availble?>"
                            aria-describedby="helpId"
                            placeholder=""
                        />
                    </div>
                    <div class="mb-3">
                        <label for="" class="form-label"> desciption</label>
                        <input
                            type="text"
                            class="form-control"
                            name="desciption"
                            id=""
                            value="<?= $desciption?>"
                            aria-describedby="helpId"
                            placeholder=""
                        />
                    </div>
                    <div
                        class="container text-center"
                    >
                        <button
                            type="submit"
                            class="btn btn-primary"
                        >
                            Submit
                        </button>
                        
                    </div>
                    
                </form>
            </div>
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