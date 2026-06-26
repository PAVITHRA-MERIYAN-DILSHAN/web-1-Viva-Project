

<!DOCTYPE html>

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <title>darko</title>


  <link rel="stylesheet" href="bootstrap.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.9.1/font/bootstrap-icons.css">
  <link rel="stylesheet" href="myproduct.css" />
  


  

</head>

<body>

<div class="window1">
	<div class="window">

		<aside class="sidebar">
			<div class="top-bar">
				<p class="logo">DARKO</p>
			</div>

			<div class="search-box">
				<input type="text" placeholder="Search..."/>
				<p class="fa fa-search"></p>
			</div>

			<menu class="menu">
				<p class="menu-name">Movie trailers</p>
				<ul>
					
					<li><a href="adminPanel.php">AdminPanel</a></li>
					<li><a href="invoice.css">Invoice</a></li>
					<li><a href="home.php">Home Page</a></li>
					<li><a href="#">Drama</a></li>
					<li><a href="#">Horror</a></li>
					<li><a href="#">Action</a></li>
					<li><a href="#">Live</a></li>
				</ul>

				<div class="separator"></div>

				<ul class="no-bullets">
					<li><a href="#">Latest news</a></li>
					<li><a href="#">Critic reviews</a></li>
					<li><a href="#">Box office</a></li>
					<li><a href="#">Top 250</a></li>
				</ul>

				<div class="separator"></div>
			</menu>
		</aside>


		<div class="main" role="main">

			<div class="top-bar">

				<div class="profile-box">
					<div class="circle"></div>
					<span class="arrow fa fa-angle-down"></span>
				</div>

				<ul class="top-menu">
					<li class="menu-icon trigger-sidebar-toggle">
						<div class="line"></div>
						<div class="line"></div>
						<div class="line"></div>
					</li>
					<li><a href="#">Headlines</a></li>
					<li><a href="#">Articles</a></li>
					<li class="active"><a href="#">Movies & Films</a></li>
					<li><a href="#">Television</a></li>
					<li><a href="#">Music</a></li>
					
				</ul>

			</div> <!-- top bar -->


			<div class="featured-movie">
				<img class="cover" src="https://i.redd.it/whiv9h1s1h9d1.png" alt="" class="cover" />
				

				<div class="bottom-bar">
					<div class="title-container">
						<span class="fa fa-play-circle"></span>
					
					</div>

					
				</div> <!-- bottom bar -->
			</div> <!-- featured -->


			<div class="movie-list">
				<div class="title-bar">
					<div class="left">
						<p class="bold">Popular Trailers</p>
						<p class="grey">Action / Adventure</p>
					</div> <!-- left -->
					<div class="right">
						
					
					</div> <!-- right -->
				</div> <!-- title-bar -->

				<ul class="list">
					<li>
						<img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSNr6F4kx5uWh3o1JMlJCIenx6P36gYITe0QA&s" alt="" class="cover" />
						<p class="title">Marco</p>
						<p class="genre">Action, Crime</p>
					</li>
					<li>
						<img src="https://timesofindia.indiatimes.com/thumb.cms?msid=114812058&width=200&height=281" alt="" class="cover" />
						<p class="title">Amaran</p>
						<p class="genre">Action</p>
					</li>
					<li>
						<img src="https://s3-us-west-2.amazonaws.com/s.cdpn.io/22043/2014-03-08_140239_kyg9i7_1.png" alt="" class="cover" />
						<p class="title">Need For Speed</p>
						<p class="genre">Action, Crime</p>
					</li>
					<li>
						<img src="https://s3-us-west-2.amazonaws.com/s.cdpn.io/22043/2014-03-08_140052_dq4dyx_1.png" alt="" class="cover" />
						<p class="title">The Amazing Spiderman</p>
						<p class="genre">Action, Adventure</p>
					</li>
					<li>
						<img src="https://images.saymedia-content.com/.image/t_share/MTg4MzEyNDQ0MzQ1NTI1MjYy/allin-tamil-movies.jpg" alt="" class="cover" />
						<p class="title">Pushpa</p>
						<p class="genre">Action, Adventure</p>
					</li>
					<li>
						<img src="https://s3-us-west-2.amazonaws.com/s.cdpn.io/22043/2014-03-08_140248_fmufrz_1.png" alt="" class="cover" />
						<p class="title">Divergent</p>
						<p class="genre">Action, Sci-Fi</p>
					</li>
					<li>
						<img src="https://s3-us-west-2.amazonaws.com/s.cdpn.io/22043/2014-03-08_140401_aewzsy_1.png" alt="" class="cover" />
						<p class="title">Guardians of the Galaxy</p>
						<p class="genre">Action, Adventure</p>
					</li>
					
				</ul>

				<a href="home.php" class="load-more">Show more movies <span class="fa fa-plus"></span></a>

			</div> <!-- movie list -->


		</div> <!-- main -->

	</div> <!-- window -->
</div> <!-- window margin -->


<script src="script.js"></script>
</body>
</html>