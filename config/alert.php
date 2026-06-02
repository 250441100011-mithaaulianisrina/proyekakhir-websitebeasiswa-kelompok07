<?php

function showAlert()
{
    if (isset($_SESSION['success'])) {

        echo '

        <div class=\"mb-4 p-4 rounded-xl bg-green-100 text-green-700 font-semibold\">
            ' . $_SESSION['success'] . '
        </div>

        ';

        unset($_SESSION['success']);
    }

    if (isset($_SESSION['error'])) {

        echo '

        <div class=\"mb-4 p-4 rounded-xl bg-red-100 text-red-700 font-semibold\">
            ' . $_SESSION['error'] . '
        </div>

        ';

        unset($_SESSION['error']);
    }
}

?>