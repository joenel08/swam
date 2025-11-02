<!DOCTYPE html>
<html lang="en">
<?php include_once("partials/_header.php");

?>

<style>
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

                    <li class="nav-item active dropdown mx-2">
                        <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button"
                            data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            Events <i class="fa fa-caret-down"></i>
                        </a>
                        <div class="dropdown-menu" id="orgdropdown" aria-labelledby="navbarDropdown">


                        </div>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link mx-2" href="#">About</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link mx-2 text-primary" href="login.php"><i class="fas fa-cog"></i></a>
                    </li>

                </ul>

            </div>
        </div>
    </nav>
    <?php
    function timeAgo($date)
    {
        $now = new DateTime();
        $date_created = new DateTime($date);
        $diff = $now->diff($date_created);

        if ($diff->y > 0)
            return $diff->y . " year" . ($diff->y > 1 ? "s" : "") . " ago";
        elseif ($diff->m > 0)
            return $diff->m . " month" . ($diff->m > 1 ? "s" : "") . " ago";
        elseif ($diff->d > 0)
            return $diff->d . " day" . ($diff->d > 1 ? "s" : "") . " ago";
        elseif ($diff->h > 0)
            return $diff->h . " hour" . ($diff->h > 1 ? "s" : "") . " ago";
        elseif ($diff->i > 0)
            return $diff->i . " minute" . ($diff->i > 1 ? "s" : "") . " ago";
        else
            return "just now";
    }

    ?>
    <div class="bg-white py-3">
        <div class="container ">
        <?php


$sql = "SELECT `e_id`, `start_date`, `end_date`, `eventBanner`, `eventTitle`, `content`, `date_created` 
FROM `events_list` 
ORDER BY `start_date` DESC";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) { ?>
            <div class="card-box ribbon-box">
 
                     <img src='assets/eventBanner/<?php echo $row['eventBanner']; ?>'
                                            class='img-fluid rounded-start' alt='Event Banner'
                                            style='height: 100%; object-fit: cover;'>
                        <div class="ribbon ribbon-primary float-left"><i class="mdi mdi-calendar mr-1"></i> <?php echo timeAgo($row['date_created']) ?></div>
                        
                        <h5 class="text-primary float-right mt-0"><?php echo $row['eventTitle'] ?></h5>
                        <div class="ribbon-content">
                            <p class="mb-0"><?php echo  htmlspecialchars($row['content']); ?> </p>
                        </div>

                
            </div>
            <?php }
                } ?>
        </div>
    </div>

    <?php include_once("homefooter.php"); ?>

    <?php include_once("partials/_footerPlugins.php"); ?>

    <script>
        // Add event listener to all View Details buttons
        document.querySelectorAll('[data-bs-toggle="modal"]').forEach(button => {
            button.addEventListener('click', function () {
                const modalId = this.getAttribute('data-bs-target');
                console.log(`Opening modal: ${modalId}`);
            });
        });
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