<?php

namespace Controllers;

use Models\Model_mhs;

class Mahasiswa
{
    private $mhs;

    public function __construct()
    {
        $this->mhs = new Model_mhs();
    }

    public function index()
    {
        require_once 'app/Views/index.php';
    }
    public function data()
    {
        $rs = $this->mhs->lihatData();
        require_once('app/Views/mhsList.php');
    }
    public function edit()
    {
        if (!isset($_GET['i'])) {
            die("ID tidak ditemukan");
        }
        $rs = $this->mhs->lihatDataDetail($_GET['i']);
        require_once('app/Views/mhsEdit.php');
    }

    function show_data()
    {
        if (!isset($_GET['i'])) {
            //jika tidak ada parameter id yang dikirim, maka akan menampilkan semua data yang ada
            $rs = $this->mhs->lihatData();
            require_once('app/Views/mhsList.php');
        } else {
            //ada parameter id yang dikirim, tampilkan detail dari salah satu data yang dipilih
            $rs = $this->mhs->lihatDataDetail($_GET['i']);
            require_once('app/Views/mhsDetail.php');
        }
    }

    function save()
    {
        $nim =  $_POST['nim'];
        $nama = $_POST['nama'];

        //penyimpanan data ke model
        $this->mhs->simpanData($nim, $nama);
        $this->index(); //controller dikembalikan ke method index setelah selesai mengakses method ini.
    }

    function update()
    {
        $id = $_POST['id'];
        $nim =  $_POST['nim'];
        $nama = $_POST['nama'];

        //update data ke model
        $this->mhs->updateData($id, $nim, $nama);
        $this->data();
    }

    function delete()
    {
        if (!isset($_GET['i'])) {
            die("ID tidak ditemukan");
        }
        $id = $_GET['i'];

        //hapus data di model
        $this->mhs->deleteData($id);
        $this->data();
    }
}
