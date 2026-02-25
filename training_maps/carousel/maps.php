<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GOOGLE MAPS DAW</title>

    <link href="../assets/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="carousel.css" rel="stylesheet" />
</head>

<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark py-2 fixed-top">
  <div class="container-fluid">

    <header data-bs-theme="dark">
      <nav class="navbar navbar-expand-md navbar-dark fixed-top bg-dark">
        <div class="container-fluid">
          <button
            class="navbar-toggler"
            type="button"
            data-bs-toggle="collapse"
            data-bs-target="#navbarCollapse"
            aria-controls="navbarCollapse"
            aria-expanded="false"
            aria-label="Toggle navigation"
          >
            <span class="navbar-toggler-icon"></span>
          </button>
          <div class="collapse navbar-collapse" id="navbarCollapse">
            <form class="d-flex" role="search">
              <input
                class="form-control me-2"
                type="search"
                placeholder="Search"
                aria-label="Search"
              />
              <button class="btn btn-outline-success" type="submit">
                Search
              </button>
            </form>
          </div>
        </div>
      </nav>
    </header>

  </div>
</nav>

<!-- carousel -->
<div id="myCarousel" class="carousel slide mb-6" data-bs-ride="carousel">
  <div class="carousel-indicators">
    <button type="button" data-bs-target="#myCarousel" data-bs-slide-to="0" class="active"></button>
    <button type="button" data-bs-target="#myCarousel" data-bs-slide-to="1"></button>
    <button type="button" data-bs-target="#myCarousel" data-bs-slide-to="2"></button>
    <button type="button" data-bs-target="#myCarousel" data-bs-slide-to="3"></button>
    <button type="button" data-bs-target="#myCarousel" data-bs-slide-to="4"></button>
  </div>

  <div class="carousel-inner">
    <div class="carousel-item active">
      <img src="https://cdn.britannica.com/73/3473-050-3A33E719/Flag-Philippines.jpg" class="d-block w-100" width="100%" height="100%">
            <div class="container">
              <div class="carousel-caption">
                <label>The Philippines</label>
                <p>Capital: Manila</p>
              </div>
            </div>
    </div>


    <div class="carousel-item">
      <img src="https://static.vecteezy.com/system/resources/previews/029/574/379/original/flat-illustration-of-japan-flag-japan-flag-free-vector.jpg" class="d-block w-100" width="100%" height="100%">
            <div class="container">
              <div class="carousel-caption">
                <label>Japan</label>
                <p>Capital: Tokyo</p>
              </div>
            </div>
    </div>

    <div class="carousel-item">
      <img src="https://th.bing.com/th/id/OIP.5k3WNuXphz58RseLAG2n-wHaD9?w=314&h=180&c=7&r=0&o=7&dpr=1.2&pid=1.7&rm=3" class="d-block w-100" width="100%" height="100%">
                  <div class="container">
              <div class="carousel-caption">
                 <label>United States of America</label>
                <p>Capital: Washington, D.C</p>
              </div>
            </div>
    </div>

        <div class="carousel-item">
      <img src="https://th.bing.com/th/id/OIP.V14v5L6VghCv5WXUskcEQAHaEK?w=291&h=180&c=7&r=0&o=7&dpr=1.2&pid=1.7&rm=3" class="d-block w-100" width="100%" height="100%">
                  <div class="container">
              <div class="carousel-caption">
                 <label>Vietnam</label>
                <p>Capital: Hanoi</p>
              </div>
            </div>
    </div>

        <div class="carousel-item">
      <img src="https://th.bing.com/th/id/OIP.QVqhP3xS_gY4J2bktHUyhwHaEK?w=390&h=185&c=7&r=0&o=7&dpr=1.2&pid=1.7&rm=3" class="d-block w-100" width="100%" height="100%">
                  <div class="container">
              <div class="carousel-caption">
                 <label>Australia</label>
                <p>Capital: Canberra</p>
              </div>
            </div>
    </div>
  </div>




  <button class="carousel-control-prev" type="button" data-bs-target="#myCarousel" data-bs-slide="prev">
    <span class="carousel-control-prev-icon"></span>
  </button>
  <button class="carousel-control-next" type="button" data-bs-target="#myCarousel" data-bs-slide="next">
    <span class="carousel-control-next-icon"></span>
  </button>
</div>



<script src="../assets/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>