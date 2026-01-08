<?php
include "config/koneksi.php";

$projects = mysqli_query($conn, "SELECT * FROM projects");

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portfolio</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class'
        }
    </script>
</head>

<body class="bg-yellow-50 dark:bg-gray-900 text-gray-800 dark:text-gray-100 transition-colors duration-500">

    <nav class="bg-white dark:bg-gray-900 shadow-md sticky top-0 z-50">
        <div class="container mx-auto flex justify-between items-center px-3 py-4">
            <h1 class="text-lg font-semibold text-red-900 dark:text-gray-100">delviaa</h1>
            <div class="flex items-center space-x-6">
                <ul class="flex space-x-6 text-gray-600 dark:text-gray-300">
                    <li><a href="#" class="hover:text-red-900">About</a></li>
                    <li><a href="#projects" class="hover:text-red-900">Projects</a></li>
                    <li><a href="#contact" class="hover:text-red-900">Contact Me</a></li>
                </ul>

                <button id="themeToggle" class="p-2 rounded-full bg-gray-200 dark:bg-gray-700 hover:scale-110 transition-transform"> 
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 block dark:hidden text-gray-800" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6"> 
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21.752 15.002A9.72 9.72 0 0 1 18 15.75c-5.385 0-9.75-4.365-9.75-9.75 0-1.33.266-2.597.748-3.752A9.753 9.753 0 0 0 3 11.25C3 16.635 7.365 21 12.75 21a9.753 9.753 0 0 0 9.002-5.998Z" /> 
                    </svg> 
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 hidden dark:block" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6"> 
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v2.25m6.364.386-1.591 1.591M21 12h-2.25m-.386 6.364-1.591-1.591M12 18.75V21m-4.773-4.227-1.591 1.591M5.25 12H3m4.227-4.773L5.636 5.636M15.75 12a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0Z" /> 
                    </svg> 
                </button>
            </div>
        </div>
    </nav>

    <section class="flex flex-col items-center text-center px-6 p-[5rem]"> 
        <div class="relative inline-block"> 
            <h2 class="text-red-900 text-[8rem] font-extrabold leading-none select-none">
                delvia mareta<br>port----folio
            </h2> 
            <img src="img/pic.jpg" alt="Delvia" class="w-60 h-80 object-cover relative mt-[-7rem] left-1/2 transform -translate-x-1/2 shadow-xl"/> 
        </div> 
        <p class="max-w-3xl mt-40 text-lg leading-relaxed"> 
            I combine my skills in UI/UX design and front-end development to build user-centered digital products. 
            I enjoy collaborating with creative teams and am always open to new ideas to create innovative solutions. 
        </p> 
    </section>

    <section id="services" class="max-w-6xl mx-auto px-6 py-16 grid grid-cols-1 md:grid-cols-4 gap-8 text-center"> 
        <div class="p-6 border border-red-900 dark:border-gray-700 rounded-2xl hover:shadow-lg hover:dark:shadow-gray-700 shadow-lg transition"> 
            <h3 class="text-xl text-red-900 font-semibold mb-2">UI/UX Designer</h3> 
            <p class="text-gray-600 dark:text-gray-400 text-sm mb-3">Create interestings user interface using Figma</p> 
            <a href="#" class="text-red-900 dark:text-white font-medium">More →</a> 
        </div> 
        <div class="p-6 border border-red-900 dark:border-gray-700 rounded-2xl hover:shadow-lg hover:dark:shadow-gray-700 shadow-lg transition"> 
            <h3 class="text-xl text-red-900 font-semibold mb-2">Front-End Developer</h3> 
            <p class="text-gray-600 dark:text-gray-400 text-sm mb-3">Build responsive website interface using React.Js</p> 
            <a href="#" class="text-red-900 dark:text-white font-medium">More →</a> 
        </div> 
        <div class="p-6 border border-red-900 dark:border-gray-700 rounded-2xl hover:shadow-lg hover:dark:shadow-gray-700 shadow-lg transition"> 
            <h3 class="text-xl text-red-900 font-semibold mb-2">UI/UX Designer</h3> 
            <p class="text-gray-600 dark:text-gray-400 text-sm mb-3">Create interestings user interface using Figma</p> 
            <a href="#" class="text-red-900 dark:text-white font-medium">More →</a> 
        </div> 
        <div class="p-6 border border-red-900 dark:border-gray-700 rounded-2xl hover:shadow-lg hover:dark:shadow-gray-700 shadow-lg transition"> 
            <h3 class="text-xl text-red-900 font-semibold mb-2">Front-End Developer</h3> 
            <p class="text-gray-600 dark:text-gray-400 text-sm mb-3">Build responsive website interface using React.Js</p> 
            <a href="#" class="text-red-900 dark:text-white font-medium">More →</a> 
        </div> 
    </section>

    <section id="projects" class="max-w-6xl mx-auto px-6 py-20">
        <h2 class="text-3xl text-red-900 font-bold mb-10 text-center">My Projects</h2>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-10">

            <?php while ($p = mysqli_fetch_assoc($projects)) : ?>
                <div>
                    <img src="img/<?= $p['image']; ?>" alt="<?= $p['title']; ?>" class="rounded-xl shadow-md" />
                    <div class="flex justify-between mt-3 text-sm text-gray-600 dark:text-gray-400">
                        <p><?= $p['title']; ?></p>
                        <span class="px-3 py-1 bg-yellow-100 dark:bg-gray-800 rounded-full">
                            <?= $p['description']; ?>
                        </span>
                    </div>
                </div>
            <?php endwhile; ?>

        </div>
    </section>

    <section id="contact" class="max-w-4xl mx-auto px-6 py-20">
        <h2 class="text-3xl text-red-900 font-bold mb-6 text-center">
            Contact Me
        </h2>

        <form action="contact.php" method="POST"
            class="bg-white dark:bg-gray-800 p-8 rounded-xl shadow-md">

            <input type="text" name="name" placeholder="Name"
                class="w-full mb-4 p-3 border rounded" required>

            <input type="email" name="email" placeholder="Email"
                class="w-full mb-4 p-3 border rounded" required>

            <textarea name="message" rows="5" placeholder="Message"
                    class="w-full mb-4 p-3 border rounded" required></textarea>

            <button type="submit"
                    class="bg-red-900 text-white px-6 py-2 rounded hover:bg-red-800">
                Send message
            </button>
        </form>
    </section>

    <footer class="bg-yellow-100 dark:bg-gray-900 text-center py-8 text-sm">
        Delvia Mareta Dealova / A11.2024.15658
    </footer>

    <script> 
        const themeToggle = document.getElementById('themeToggle'); 
        const html = document.documentElement; 
        
        if (localStorage.getItem('theme') === 'dark') { 
            html.classList.add('dark'); 
        } else { 
            html.classList.remove('dark'); 
        } 
        
        themeToggle.addEventListener('click', () => { 
            html.classList.toggle('dark'); 
            if (html.classList.contains('dark')) { 
                localStorage.setItem('theme', 'dark'); 
            } else { 
                localStorage.setItem('theme', 'light'); 
            } 
        }); 
    </script>

</body>
</html>