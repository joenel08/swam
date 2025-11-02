
<div class="navbar-custom">
    <ul class="list-unstyled topnav-menu float-right mb-0">

   
        <li class="dropdown notification-list">
            <?php
            // echo $_SESSION['login_type'];
            if($_SESSION['login_type'] == 1) {  ?>
            <a class="nav-link dropdown-toggle  waves-effect waves-light" data-toggle="dropdown" href="#" role="button"
                aria-haspopup="false" aria-expanded="false">
                <i class="fe-bell noti-icon"></i>
                <span class="badge badge-danger rounded-circle noti-icon-badge" style="display: none;">0</span>

            </a>
            <?php } ?>
            <div class="dropdown-menu dropdown-menu-right dropdown-lg">
                <div class="dropdown-item noti-title">
                    <h5 class="m-0">
                        <span class="float-right">
                            <a href="javascript:void(0);" onclick="markAll()" class="text-dark">
                                <small>Clear All</small>
                            </a>
                        </span>Notification
                    </h5>
                </div>

                <div class="slimscroll noti-scroll">
                    <!-- <a href="javascript:void(0);" class="dropdown-item notify-item active">
                        <div class="notify-icon bg-soft-primary text-primary">
                            <i class="mdi mdi-comment-account-outline"></i>
                        </div>
                        <p class="notify-details">Doug Dukes uploaded a file titled 
                            <small class="text-muted">1 min ago</small>
                        </p>
                    </a>
                      -->
                </div>

                <a href="./index.php?page=folder_list"
                    class="dropdown-item text-center text-primary notify-item notify-all">
                    View all
                    <i class="fi-arrow-right"></i>
                </a>
            </div>


        <li class="dropdown notification-list">
            <a class="nav-link dropdown-toggle nav-user mr-0 waves-effect waves-light" data-toggle="dropdown" href="#"
                role="button" aria-haspopup="false" aria-expanded="false">
                <img src="\swam\assets\uploads\<?php echo $_SESSION['login_avatar'] ?>" alt="user-image"
                    class="rounded-circle">
                <span class="pro-user-name ml-1">
                    <?php echo $_SESSION['login_name']; ?> <i class="mdi mdi-chevron-down"></i>
                </span>
            </a>
            <div class="dropdown-menu dropdown-menu-right profile-dropdown ">
                <!-- item-->
                <div class="dropdown-header noti-title">
                    <h6 class="text-overflow m-0">Welcome !</h6>
                </div>

                <!-- item-->
                <a href="javascript:void(0);" class="dropdown-item notify-item">
                    <i class="remixicon-account-circle-line"></i>
                    <span>My Account</span>
                </a>

                <div class="dropdown-divider"></div>

                <!-- item-->
                <a href="ajax.php?action=logout" class="dropdown-item notify-item">
                    <i class="remixicon-logout-box-line"></i>
                    <span>Logout</span>
                </a>

            </div>
        </li>


        <li class="dropdown notification-list">
            <a href="javascript:void(0);" class="nav-link right-bar-toggle waves-effect waves-light">
                <i class="fe-settings noti-icon"></i>
            </a>
        </li>


    </ul>

    <!-- LOGO -->
    <div class="logo-box">
        <a href="index.html" class="logo text-center">
            <span class="logo-lg">
                <img src="\swam\assets\images\cabagan.png" alt="" height="30">
                <span class="logo-lg-text-light pt-2">SWAM</span>
            </span>
            <span class="logo-sm">
                <!-- <span class="logo-sm-text-dark">X</span> -->
                <img src="\swam\assets\images\logo.png" alt="" height="24">
            </span>
        </a>
    </div>

    <ul class="list-unstyled topnav-menu topnav-menu-left m-0">
        <li>
            <button class="button-menu-mobile waves-effect waves-light">
                <i class="fe-menu"></i>
            </button>
        </li>
     
    </ul>

</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        fetchNotifications();
        fetchNotificationCount();

        // Event delegation for dynamically added notifications
        document.querySelector('.slimscroll.noti-scroll').addEventListener('click', function (event) {
            const target = event.target.closest('.notify-item');
            if (target && target.dataset.notificationId && target.dataset.type) {
                const notificationId = target.dataset.notificationId;
                const type = target.dataset.type;
                
                // Handle click based on notification type
                handleNotificationClick(type, notificationId);
            }
        });

        function fetchNotifications() {
            fetch('ajax.php?action=fetch_notifications')
                .then(response => response.json())
                .then(data => {
                    const notificationContainer = document.querySelector('.slimscroll.noti-scroll');
                    notificationContainer.innerHTML = ''; // Clear existing notifications

                    if (data.length > 0) {
                        data.forEach(notification => {
                            const notificationItem = createNotificationItem(notification);
                            notificationContainer.innerHTML += notificationItem;
                        });
                    } else {
                        notificationContainer.innerHTML = '<p class="dropdown-item text-center">No new notifications</p>';
                    }
                })
                .catch(error => {
                    console.error('Error fetching notifications:', error);
                });
        }

        function createNotificationItem(notification) {
            let icon = '';
            let badgeClass = '';
            
            switch(notification.type) {
                case 'new_user':
                    icon = 'mdi-account-plus';
                    badgeClass = 'bg-soft-success text-success';
                    break;
                case 'withdrawal':
                    icon = 'mdi-cash-minus';
                    badgeClass = 'bg-soft-warning text-warning';
                    break;
                default:
                    icon = 'mdi-bell';
                    badgeClass = 'bg-soft-primary text-primary';
            }
            
            return `
                <a href="javascript:void(0);" class="dropdown-item notify-item active" 
                   data-notification-id="${notification.type === 'new_user' ? notification.user_id : notification.withdrawal_id}" 
                   data-type="${notification.type}">
                    <div class="notify-icon ${badgeClass}">
                        <i class="mdi ${icon}"></i>
                    </div>
                    <p class="notify-details">
                        <strong>${notification.title}</strong>
                    </p>
                    <p class="notify-details mb-1">
                        ${notification.message}
                    </p>
                    <p class="text-muted mb-0 user-msg">
                        <small>${timeAgo(notification.timestamp)}</small>
                    </p>
                </a>
            `;
        }

        function handleNotificationClick(type, id) {
            switch(type) {
                case 'new_user':
                    // Redirect to user management page
                    window.location.href = './index.php?page=user_list';
                    break;
                case 'withdrawal':
                    // Redirect to withdrawals page
                    window.location.href = './index.php?page=withdrawals';
                    break;
                default:
                    console.log('Notification clicked:', type, id);
            }
        }

        function fetchNotificationCount() {
            fetch('ajax.php?action=fetch_notification_count')
                .then(response => response.json())
                .then(data => {
                    const countElement = document.querySelector('.noti-icon-badge');
                    if (data.unread_count > 0) {
                        countElement.textContent = data.unread_count;
                        countElement.style.display = 'inline-block';
                    } else {
                        countElement.style.display = 'none';
                    }
                })
                .catch(error => {
                    console.error('Error fetching notification count:', error);
                });
        }

        function timeAgo(date) {
            const diff = (new Date() - new Date(date)) / 1000;
            if (diff < 60) return `${Math.floor(diff)} seconds ago`;
            if (diff < 3600) return `${Math.floor(diff / 60)} minutes ago`;
            if (diff < 86400) return `${Math.floor(diff / 3600)} hours ago`;
            return `${Math.floor(diff / 86400)} days ago`;
        }

        // Periodically check for new notifications
        setInterval(fetchNotificationCount, 30000); // Check every 30 seconds
    });

    function markAll() {
        fetch('ajax.php?action=mark_all_notification', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({}),
        }).then(response => response.json())
            .then(data => {
                if (data.status === 'success') {
                    // Refresh the page to clear notifications
                    location.reload();
                } else {
                    console.error('Failed to mark all as read:', data);
                }
            })
            .catch(error => {
                console.error('Error:', error);
            });
    }
</script>