<header>
    <nav>
        <a href="index.php" class="My_name">SAKIRA SHAHI / LOVE AND WAR</a>
        <ul class="Info">
            <li><a href="index.php#home" class="WInfo">Home</a></li>
            <li><a href="index.php#details" class="WInfo">Details</a></li>
            <li><a href="index.php#learning" class="WInfo">Learning</a></li>
            <li><a href="#contact" class="WInfo">Contact</a></li>
            @if($currentUser)
                <li><a href="add.php" class="WInfo">Add course</a></li>
                <li>{{ $currentUser }}</li>
                <li><a href="logout.php" class="WInfo">Logout</a></li>
            @else
                <li><a href="login.php" class="WInfo">Login</a></li>
                <li><a href="register.php" class="WInfo">Register</a></li>
            @endif
        </ul>
    </nav>
    <h1 id="home">Portfolio - Sakira shahi</h1>
</header>
