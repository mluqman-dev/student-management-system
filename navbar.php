<?php

// Current page name (for active link)
$page = basename($_SERVER['PHP_SELF']);
?>

<!--  NAVBAR  -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm py-3">
    <div class="container-fluid px-4">

        <!-- Brand -->
        <a class="navbar-brand fw-bold" href="view_students.php">
            STUDENT MANAGEMENT SYSTEM
        </a>

        <!-- Mobile Toggle Button -->
        <button class="navbar-toggler" type="button"
                data-bs-toggle="collapse" data-bs-target="#mainNavbar"
                aria-controls="mainNavbar" aria-expanded="false"
                aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNavbar">

            <!-- Navigation Links -->
            <ul class="navbar-nav me-auto gap-lg-3 fw-bold">
                <li class="nav-item">
                    <a class="nav-link <?= $page == 'view_students.php' ? 'active' : '' ?>"
                       href="view_students.php">STUDENTS</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $page == 'index.php' ? 'active' : '' ?>"
                       href="index.php">ADD STUDENT</a>
                </li>
            </ul>

            <!-- Search Bar -->
            <form class="d-flex position-relative me-lg-3 mt-3 mt-lg-0"
                  action="search.php" method="GET" id="searchForm">

                <input class="form-control" type="search" name="q"
                       id="searchInput" placeholder="Search student name..."
                       autocomplete="off">

                <button class="btn btn-outline-light ms-2" type="submit">Search</button>

                <!-- Live Search Suggestions -->
                <div id="searchSuggestions"
                     class="list-group position-absolute w-100 shadow"
                     style="top: 100%; z-index: 1050; display: none;">
                </div>
            </form>

            <!-- User + Logout -->
            <div class="d-flex align-items-center gap-2 mt-3 mt-lg-0">
                <span class="text-white">
                    Hello, <?= htmlspecialchars($_SESSION['username'] ?? '') ?>
                </span>
                <a href="logout.php?action=logout" class="btn btn-outline-danger btn-sm">Logout</a>
            </div>

        </div>
    </div>
</nav>

        <!-- LIVE SEARCH SCRIPT -->
<script>
    const searchInput = document.getElementById("searchInput");
    const suggestions = document.getElementById("searchSuggestions");
    const searchForm  = document.getElementById("searchForm");

    let searchTimer;

    searchInput.addEventListener("input", function () {

        const query = this.value.trim();

        // cancel the old timer
        clearTimeout(searchTimer);

        // Input is empty the suggestions is disable
        if (query === "") {
            suggestions.innerHTML = "";
            suggestions.style.display = "none";
            return;
        }

        // 300ms wait for send request
        searchTimer = setTimeout(async function () {
            try {
                const response = await fetch(
                    "search.php?ajax=1&q=" + encodeURIComponent(query)
                );
                const students = await response.json();

                suggestions.innerHTML = "";

                if (students.length === 0) {
                    suggestions.innerHTML =
                        '<div class="list-group-item text-muted">No students found</div>';
                } else {
                    students.forEach(function (student) {
                        const item = document.createElement("button");
                        item.type = "button";
                        item.className = "list-group-item list-group-item-action";
                        item.textContent = student.fullName;

                        item.addEventListener("click", function () {
                            searchInput.value = student.fullName;
                            suggestions.style.display = "none";
                            searchForm.submit();
                        });

                        suggestions.appendChild(item);
                    });
                }
                suggestions.style.display = "block";

            } catch (error) {
                console.error("Search error:", error);
            }
        }, 300);
    });

    // the outside is click so the suggesion is closed
    document.addEventListener("click", function (event) {
        if (!searchForm.contains(event.target)) {
            suggestions.style.display = "none";
        }
    });
</script>