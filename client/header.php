<nav class="navbar navbar-expand-lg navbar-light bg-light">
  <div class="container-fluid">
    <a class="navbar-brand" href="#"><img src="./public/logo.png" /></a>

    <div class="collapse navbar-collapse">
      <ul class="navbar-nav">

        <li class="nav-item">
          <a class="nav-link active" href="./">Home</a>
        </li>

        <?php if (isset($_SESSION['user']['username'])) { ?>

          <li class="nav-item">
            <a class="nav-link" href="?logout=true">Logout</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="?ask=true">Ask A Question</a>
          </li>

        <?php } else { ?>

          <li class="nav-item">
            <a class="nav-link" href="?login=true">Login</a>
          </li>

          <li class="nav-item">
            <a class="nav-link" href="?signup=true">SignUp</a>
          </li>

        <?php } ?>

        <li class="nav-item">
          <a class="nav-link" href="#">Category</a>
        </li>

        <li class="nav-item">
          <a class="nav-link" href="#">Latest Question</a>
        </li>

      </ul>
    </div>
  </div>
</nav>