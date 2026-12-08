<?php
include 'db.php';

$result=$conn->query("select * from employees");

if($_SERVER["REQUEST_METHOD"]==="POST"){

$name=$_POST["name"];
$email=$_POST["email"];
$mobile=$_POST["mobile"];
$designation=$_POST["designation"];
$department=$_POST["department"];
$salary=$_POST["salary"];
$date=$_POST["date"];

$sql=$conn->prepare("insert into employees(ename, email, mobile, designation, department, salary, date) values(?,?,?,?,?,?,?)");
$sql->bind_param("ssissss", $name,$email,$mobile,$designation,$department,$salary,$date);

if($sql->execute()){
    header("Location:dashboard.php");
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
             <nav
                class="navbar navbar-expand-sm navbar-light bg-light"
             >
                <div class="container">
                    <a class="navbar-brand" href="dashboard.php">Home</a>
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
                                <a class="nav-link active" href="#" aria-current="page"
                                    >Hello <?php echo $_SESSION["name"]?>
                                    <span class="visually-hidden">(current)</span></a
                                >
                            </li>
                           
                        </ul>
                        <form class="d-flex my-2 my-lg-0">
                            
                            <a
                                name=""
                                id=""
                                class="btn btn-success"
                                href="logout.php"
                                role="button"
                                >Logout</a
                            >
                            
                        </form>
                    </div>
                </div>
             </nav>
             
        </header>
        <main>

        <form action="" method="POST">
            <div
                class="container border shadow my-3 p-4 col-5 rounded"
            >
                <div class="mb-3">
                    <label for="" class="form-label">Employee Name</label>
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
                        type="text"
                        class="form-control"
                        name="email"
                        id=""
                        aria-describedby="helpId"
                        placeholder=""
                    />
                </div>
                <div class="mb-3">
                    <label for="" class="form-label">Mobile</label>
                    <input
                        type="text"
                        class="form-control"
                        name="mobile"
                        id=""
                        aria-describedby="helpId"
                        placeholder=""
                    />
                </div>
                <div class="mb-3">
                    <label for="" class="form-label">Designation</label>
                    <input
                        type="text"
                        class="form-control"
                        name="designation"
                        id=""
                        aria-describedby="helpId"
                        placeholder=""
                    />
                </div>
                <div class="mb-3">
                <label for="" class="form-label">Department</label>
                <select
                    class="form-select form-select-lg"
                    name="department"
                    id=""
                >
                    <option selected>Select one</option>
                    <option value="">IT</option>
                    <option value="">HR</option>
                    <option value="">Accounts</option>
                    <option value="">Sales</option>
                </select>
            </div>

            <div class="mb-3">
                <label for="" class="form-label">Salary</label>
                <input
                    type="text"
                    class="form-control"
                    name="salary"
                    id=""
                    aria-describedby="helpId"
                    placeholder=""
                />
            </div>
            <div class="mb-3">
                <label for="" class="form-label">Date</label>
                <input
                    type="date"
                    class="form-control"
                    name="date"
                    id=""
                    aria-describedby="helpId"
                    placeholder=""
                />
            </div>
            <button
                type="submit"
                class="btn btn-primary"
            >
                Submit
            </button>
            
                
            </div>
            
        </form>

        <h2 class="text-center p-4">Employees Table...</h2>

        <div
            class="table-responsive"
        >
            <table
                class="table table-primary"
            >
                <thead>
                    <tr>
                        <th scope="col">ID</th>
                        <th scope="col">Employee Name</th>
                        <th scope="col">Email</th>
                        <th scope="col">Mobile</th>
                        <th scope="col">Designation</th>
                        <th scope="col">Department</th>
                        <th scope="col">Salary</th>
                        <th scope="col">Date</th>
                        <th scope="col">Action</th>
                        <th scope="col">Action</th>

                    </tr>
                </thead>

                <?php while($row=$result->fetch_assoc()){?>
                <tr>
                    <td><?=$row["id"]?></td>
                    <td><?=$row["ename"]?></td>
                    <td><?=$row["email"]?></td>
                    <td><?=$row["mobile"]?></td>
                    <td><?=$row["designation"]?></td>
                    <td><?=$row["department"]?></td>
                    <td><?=$row["salary"]?></td>
                    <td><?=$row["date"]?></td>
                    <td><a name="" id="" class="btn btn-primary" href="edit.php?id=<?=$row["id"]?>" role="button">Edit</a></td>
                    <td><a name="" id="" class="btn btn-primary" href="delete.php?id=<?=$row["id"]?>" role="button"
                    onclick="return confirm('Are you sure want to delete this...?')">
                Delete</a></td>

                </tr>
                <?php }?>
            </table>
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
