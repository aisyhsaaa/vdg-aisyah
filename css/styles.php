/* style.css */

/* Latar belakang biru untuk seluruh halaman */
body {
    background-color: #72bedd;
    color: white;
    font-family: Arial, sans-serif;
}

/* Tampilan header */
h1 {
    text-align: center;
}

/* Tabel Daftar Bank atau ATM */
table {
    width: 80%;
    margin: 20px auto;
    border-collapse: collapse;
}

table, th, td {
    border: 1px solid #ddd;
}

th, td {
    padding: 8px 12px;
    text-align: left;
}

th {
    background-color: #2d6a4f; /* Biru gelap untuk header */
}

/* Link untuk aksi (tambah, hapus) */
a {
    color: white;
    text-decoration: none;
    padding: 6px 12px;
    background-color: #72bedd;
    border-radius: 4px;
    margin-right: 5px;
}

a:hover {
    background-color: #2d6a4f;
}

/* Form tambah daftar */
form {
    max-width: 500px;
    margin: 0 auto;
    padding: 20px;
    background-color: #2d6a4f; /* Hijau lebih gelap untuk form */
    border-radius: 8px;
    box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
}

label {
    font-weight: bold;
    margin-top: 10px;
    display: block;
}

input[type="text"], input[type="file"] {
    width: 100%;
    padding: 8px;
    margin: 5px 0 20px;
    border-radius: 4px;
    border: 1px solid #ccc;
}

input[type="submit"] {
    background-color: #34c759; /* Hijau muda untuk tombol */
    color: white;
    padding: 10px 20px;
    border: none;
    border-radius: 4px;
    cursor: pointer;
    font-size: 16px;
    width: 100%;
}

input[type="submit"]:hover {
    background-color: #2d6a4f; /* Efek hover pada tombol */
}

/* Link kembali ke daftar bank atau atm */
a {
    color: white;
    text-decoration: none;
    display: inline-block;
    margin-top: 10px;
    text-align: center;
    padding: 10px;
    background-color: #2d6a4f;
    border-radius: 4px;
    width: 100%;
}

a:hover {
    background-color: #34c759; /* Efek hover pada link */
}
