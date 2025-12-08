<!-- ========== Left Sidebar Start ========== -->
<div class="left-side-menu">

    <div class="slimscroll-menu">

        <!--- Sidemenu -->
        <div id="sidebar-menu">

            <ul class="metismenu" id="side-menu">

                <li class="menu-title">Navigation</li>

                <li>
                    <a href="./" class="waves-effect nav-link">
                        <i class="remixicon-dashboard-line"></i>
                        <span> Dashboard </span>
                    </a>
                </li>




                <li>
                    <a href="./index.php?page=points_equivalent_setup"
                        class="waves-effect nav-link nav-points_equivalent_setup">

                        <i class="mdi mdi-cash-multiple"></i>
                        <span>Points Equivalent Set-up </span>
                    </a>
                </li>


                <li>
                    <a href="./index.php?page=price_equivalent_setup"
                        class="waves-effect nav-link nav-price_equivalent_setup">
                        <i class=" mdi mdi-scale-balance"></i>
                        <span>Price Equivalent Set-up</span>
                    </a>
                </li>
                <li>
                    <a href="./index.php?page=user_list"
                        class="waves-effect nav-link nav-user_list">
                        <i class="remixicon-user-3-line"></i>
                        <span>User List</span>
                    </a>
                </li>

                <li>
                    <a href="./index.php?page=janitors_list"
                        class="waves-effect nav-link nav-janitors_list">
                   
                        <i class="remixicon-account-box-line"></i>
                        <span>Janitors List</span>
                    </a>
                </li>

                <li>
                    <a href="./index.php?page=withdrawal_list" class="waves-effect nav-link nav-withdrawal_list">
                        <i class=" mdi mdi-cash-100"></i>
                        <span>Withdrawal List </span>
                    </a>
                </li>
                <!-- <li>
                    <a href="./index.php?page=report_list" class="waves-effect nav-link nav-report_list">
                        <i class=" mdi mdi-poll"></i>
                        <span>Report List </span>
                    </a>
                </li> -->

            </ul>

        </div>
        <!-- End Sidebar -->

        <div class="clearfix"></div>

    </div>
    <!-- Sidebar -left -->

</div>
<!-- Left Sidebar End -->


<script>
    $(document).ready(function() {
        var page = '<?php echo isset($_GET['page']) ? $_GET['page'] : 'home' ?>';
        var s = '<?php echo isset($_GET['s']) ? $_GET['s'] : '' ?>';

        if (s != '') {
            page = page + '_' + s;
        }

        // Check if the page link exists in the navigation
        if ($('.nav-link.nav-' + page).length > 0) {
            // Add 'active' class to the current page link
            var currentNavLink = $('.nav-link.nav-' + page);
            currentNavLink.addClass('active');

            // Check if this is a submenu item
            var parentLi = currentNavLink.closest('li');

            if (parentLi.closest('ul').hasClass('nav-second-level')) {
                // Add 'mm-active' to the <li> containing the 'nav-second-level' and its parent <li>
                parentLi.closest('ul.nav-second-level').closest('li').addClass('mm-active');
                parentLi.addClass('mm-active');
                parentLi.closest('ul.nav-second-level').addClass('mm-show');
            } else {
                // It's a top-level item, add 'mm-active' directly to the <li> and its <a>
                parentLi.addClass('mm-active').children('a').addClass('active');
            }
        } else {

        }
    });
</script>