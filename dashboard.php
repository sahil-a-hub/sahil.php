<?php
include 'db.php';
$result = $conn-> query('select * from menu');
if($_SERVER['REQUEST_METHOD']==='POST'){
    $dish_name = $_POST['dish_name'];
    $category = $_POST['category'];
    $food_type = $_POST['food_type'];
    $price = $_POST['price'];
    $available = $_POST['available'];
    $desciption = $_POST['desciption'];

    $sql = $conn->prepare('insert into menu(dish_name , category , food_type , price , available , desciption) values (?,?,?,?,?,?)');
    $sql->bind_param('sssiis', $dish_name , $category , $food_type , $price , $available , $desciption);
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

        <nav
            class="navbar navbar-expand-sm navbar-light bg-light"
        >
            <div class="container">
                <a class="navbar-brand" href="#">Restaurant Menu Management</a>
                <button
                    class="navbar-toggler d-lg-none"
                    type="button"
                    data-bs-toggle="collapse"
                    data-bs-target="#collapsibleNavId"
                    aria-controls="collapsibleNavId"
                    aria-expanded="false"
                    aria-label="Toggle navigation"
                >
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="collapsibleNavId">
                    <ul class="navbar-nav me-auto mt-2 mt-lg-0">
                   
                        <li class="nav-item">
                            <a class="nav-link" href="#">Add Data</a>
                        </li>
                       
                    </ul>
                    <form class="d-flex my-2 my-lg-0">
              
                        <button
                            class="btn btn-outline-success my-2 my-sm-0"
                            type="submit"
                        >
                            Logout
                        </button>
                    </form>
                </div>
            </div>
        </nav>
        
     
            
        </header>
        <main>
            <h3 class="text-center p-4">Add Employees</h3>
            <div
                class="container col-5 p-4 border rounded shadow"
            >
                <form action="" method="POST">
                    <div class="mb-3">
                        <label for="" class="form-label">Dish Name</label>
                        <input
                            type="text"
                            class="form-control"
                            name="dish_name"
                            id=""
                            aria-describedby="helpId"
                            placeholder=""
                        />
                    </div>
                    <div class="mb-3">
                        <label for="" class="form-label">category</label>
                        <input
                            type="text"
                            class="form-control"
                            name="category"
                            id=""
                            aria-describedby="helpId"
                            placeholder=""
                        />
                    </div>
                    <div class="mb-3">
                        <label for="" class="form-label">food type</label>
                        <input
                            type="text"
                            class="form-control"
                            name="food_type"
                            id=""
                            aria-describedby="helpId"
                            placeholder=""
                        />
                    </div>
                    <div class="mb-3">
                        <label for="" class="form-label">Price</label>
                        <input
                            type="number"
                            class="form-control"
                            name="price"
                            id=""
                            aria-describedby="helpId"
                            placeholder=""
                        />
                    </div>
          
                    <div class="mb-3">
                        <label for="" class="form-label">Available Date Date</label>
                        <input
                            type="text"
                            class="form-control"
                            name="available"
                            id=""
                            aria-describedby="helpId"
                            placeholder=""
                        />
                    </div>
                    <div class="mb-3">
                        <label for="" class="form-label">Description</label>
                        <input
                            type="text"
                            class="form-control"
                            name="desciption"
                            id=""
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
            <h3 class="text-center p-4">Employee Details</h3>
            <div
                class="container"
            >
                <div
                    class="table-responsive"
                >
                    <table
                        class="table table-primary"
                    >
                        <thead>
                            <tr>
                                <th scope="col">id</th>
                                <th scope="col">Dish Name</th>
                                <th scope="col">Category</th>
                                <th scope="col">Food type</th>
                                <th scope="col">Price</th>
                                <th scope="col">Avalible Date</th>
                                <th scope="col">Description</th>
                                <th scope="col">Action</th>
                                <th scope="col">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while($row = $result->fetch_assoc()){ ?>
                            <tr>
                                <td><?= $row['id'] ?></td>
                                <td><?= $row['dish_name']?></td>
                                <td><?= $row['category']?></td>
                                <td><?= $row['food_type']?></td>
                                <td><?= $row['price']?></td>
                                <td><?= $row['available']?></td>
                                <td><?= $row['desciption']?></td>
                                <td><a href="update.php?id=<?= $row['id'] ?>">Edit</a></td>
                                <td><a href="delete.php?id=<?= $row['id'] ?>"
                                        onclick="return confirm('Are you sure you want to delete this record?')">Delete</a></td>
                            </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
                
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



  