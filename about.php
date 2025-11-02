<!DOCTYPE html>
<html lang="en">
<?php include_once("partials/_header.php");

?>

<style>
    #map {
        height: 100vh;
        /* Full screen map */
    }

    .dropdown-submenu {
        position: relative;

    }

    .dropdown-submenu>.dropdown-menu {
        top: 0;
        left: 100%;
        margin-top: -1px;
        display: none;
        position: absolute;
    }

    .dropdown-submenu:hover>.dropdown-menu {
        display: block;
    }

    /* Apply custom styles to the nodes */
    #orgchart_div .google-visualization-orgchart-node {
        width: 250px !important;
        /* Set width of the node */
        min-width: 250px !important;
        /* Ensure the minimum width */
    }

    /* You can also style the inner content if needed */
    #orgchart_div .google-visualization-orgchart-node div {
        padding: 10px;
    }


    .nav-item.active a {
        font-weight: bold;
        color: #1abc9c !important;
        /* Set the text color to white */
    }
</style>

<body>

    <nav class="navbar navbar-expand-lg navbar-light bg-light">
        <div class="container">
            <a class="navbar-brand text-primary font-weight-bold" href="#"><img src="assets/images/logo.png"
                    class="img-fluid" width="70" alt=""> ISUC-ORG</a>
            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent"
                aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav ml-auto">
                    <li class="nav-item ">
                        <a class="nav-link mx-2" href="home.php">Home</a>
                    </li>

                    <li class="nav-item dropdown mx-2">
                        <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button"
                            data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            Organization <i class="fa fa-caret-down"></i>
                        </a>
                        <div class="dropdown-menu" id="collegeDropdown" aria-labelledby="navbarDropdown">
                            <!-- Example college with a department list -->

                        </div>
                    </li>

                    <li class="nav-item  dropdown mx-2">
                        <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button"
                            data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            Events <i class="fa fa-caret-down"></i>
                        </a>
                        <div class="dropdown-menu" id="orgdropdown" aria-labelledby="navbarDropdown">


                        </div>
                    </li>

                    <li class="nav-item active">
                        <a class="nav-link mx-2" href="about.php">About</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link mx-2 text-primary" href="login.php"><i class="fas fa-cog"></i></a>
                    </li>

                </ul>

            </div>
        </div>
    </nav>

    <div>
    </div>
    <div class="bg-primary">

        <div class="container py-5">
            <h3 class="text-white">Mandate</h3>
            <p class="text-white"><span>The University shall provide advance instruction in the arts, agriculture and
                    natural sciences as well as in the technological and professional fields. This mandate is in
                    accordance to Presidential Decree Nos. 1434 and 1437, issued on June 10, 1978 by the then President
                    Ferdinand Marcos, establishing Isabela State University.</span></p>
            <hr>
            <h3 class="text-white">Vision</h3>
            <p class="text-white">
                A leading Research University in the ASEAN Region.
            </p>
<hr>
            <h3 class="text-white">Mission</h3>
            <p class="text-white">
                The Isabela State University is committed to develop globally competitive human, technological resources
                and services through quality instruction, innovative research, responsive community engagement and
                viable resource management programs for inclusive growth and sustainable development.
            </p>
            <!-- <div id="map"></div> -->
        </div>
    </div>


    <?php include_once("homefooter.php"); ?>

    <?php include_once("partials/_footerPlugins.php"); ?>
    <!-- google maps api -->
    <script>
        // Initialize the map
        function initMap() {
            // ISU Garita coordinates
            const isuGarita = { lat: 17.4107, lng: 121.7711 };

            // Create the map, centered on ISU Garita
            const map = new google.maps.Map(document.getElementById("map"), {
                zoom: 15,
                center: isuGarita,
            });

            // Add a marker at ISU Garita
            const marker = new google.maps.Marker({
                position: isuGarita,
                map: map,
                title: "ISU Garita, Cabagan, Isabela",
            });
        }
    </script>
    <script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyDsucrEdmswqYrw0f6ej3bf4M4suDeRgNA" loading="lazy">
    </script>

    <script>

        document.addEventListener("DOMContentLoaded", function () {
            fetch("ajax.php?action=fetch_col_dep")
                .then(response => response.json())
                .then(data => {
                    const collegeDropdown = document.getElementById("collegeDropdown");

                    for (const c_id in data) {
                        const college = data[c_id];
                        const collegeDropdownItem = document.createElement("div");
                        collegeDropdownItem.classList.add("dropdown-submenu");

                        // Create College Link
                        const collegeLink = document.createElement("a");
                        collegeLink.classList.add("dropdown-item");
                        collegeLink.classList.add("dropdown-toggle");
                        collegeLink.href = "#";
                        collegeLink.textContent = college.collegeAbbrv;

                        // Create Department List
                        const departmentList = document.createElement("ul");
                        departmentList.classList.add("dropdown-menu");

                        college.departments.forEach(department => {
                            const departmentItem = document.createElement("li");
                            const departmentLink = document.createElement("a");
                            departmentLink.classList.add("dropdown-item");
                            departmentLink.href = "organization_officers.php?dep_id=" + department.d_id;
                            departmentLink.textContent = department.depAbbrv;

                            departmentItem.appendChild(departmentLink);
                            departmentList.appendChild(departmentItem);
                        });

                        collegeDropdownItem.appendChild(collegeLink);
                        collegeDropdownItem.appendChild(departmentList);

                        collegeDropdown.appendChild(collegeDropdownItem);
                    }
                })
                .catch(error => console.error("Error fetching college data:", error));
        });

    </script>



    <script>
        document.addEventListener("DOMContentLoaded", function () {
            fetch("ajax.php?action=fetch_organization")
                .then(response => response.json())
                .then(data => {
                    const collegeDropdown = document.getElementById("orgdropdown");

                    data.forEach(organization => {
                        const organizationItem = document.createElement("a");
                        organizationItem.classList.add("dropdown-item");
                        organizationItem.href = `events_list.php?o_id=${organization.o_id}`;
                        organizationItem.textContent = organization.societyAbbrv;

                        collegeDropdown.appendChild(organizationItem);
                    });
                })
                .catch(error => console.error("Error fetching organization data:", error));
        });

    </script>
</body>

</html>