<?php
// stops from triggering "sessions had already been started" notice
if(session_status() === PHP_SESSION_NONE){
    session_start();
}

/**
 * Guards if user is logged in
 * - Redirects to index.php if user is not logged in
 * - returns normally if user is logged in and page continues
 */
function require_login(){
    if(!isset($_SESSION['user_id'])){
        header("Location: index.php?message=". urlencode("Please login to continue"));
        exit();
    }
}

/**
 * Checks whether the current user may edit or delete a record.
 * Allowed if they own it OR they are an admin.
 *
 * @param int $owner_id  The record's owner (e.g. listings.seller_id)
 * @return bool          true if allowed, false otherwise
 */
function is_owner_or_admin ($owner_id){
    // ?? 0 avoids a warning like logged-out vistors get 0, which matches no user
    // because ids start at 1
    return ((int) $owner_id === (int) ($_SESSION['user_id'] ?? 0)) ||
        (($_SESSION['role'] ?? '') === 'admin'); // ?? '' avoids a warning if role was never set
}

/**
 * Guards an edit/delete action on a record.
 * - Redirects to the login page (via require_login()) if user is not logged in
 * - Sends HTTP 403 Error if user is neither an admin nor an owner.
 * - if user is owner/admin, returns normally
 * 
 * @param int $owner_id  The record's owner (e.g. listings.seller_id)
 */
function require_owner($owner_id){
    require_login();

    if(!is_owner_or_admin($owner_id)) {
        // without this, PHP sends its default 200 OK which would claim success
        http_response_code(403); 
        exit('You do not have permission to do that.');
    }
}
