
<style>
    /* Hilangkan panah default dropdown bawaan bootstrap jika ingin lebih mirip Spotify */
    .dropdown-toggle::after {
        display: none;
    }

    .form-control:focus {
        background-color: #2a2a2a !important;
        box-shadow: 0 0 0 1px #ffffff;
        color: white;
    }

    .dropdown-item:hover {
        background-color: #3e3e3e;
    }

    /* Animasi saat hover profil */
    .user-profile-btn:hover {
        background-color: #282828 !important;
        transform: scale(1.02);
        }
</style>