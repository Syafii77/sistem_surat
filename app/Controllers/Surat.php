<?php namespace App\Controllers;

use App\Models\SuratModel;
use CodeIgniter\Controller;

class Surat extends Controller
{
    protected $suratModel;
    protected $helpers = ['form','url','text'];

    public function __construct()
    {
        $this->suratModel = new SuratModel();
    }

    public function index()
    {
        $jenis = $this->request->getGet('jenis') ?? 'semua';
        if (in_array($jenis, ['masuk','keluar'])) {
            $data['surats'] = $this->suratModel->where('jenis', $jenis)->orderBy('tanggal','DESC')->findAll();
        } else {
            $data['surats'] = $this->suratModel->orderBy('tanggal','DESC')->findAll();
        }
        $data['title'] = 'Daftar Surat';
        return view('surat/index', $data);
    }

    public function create()
    {
        helper('form');
        if ($this->request->getMethod() === 'post') {
            $post = $this->request->getPost();
            if (! $this->suratModel->save($post)) {
                return redirect()->back()->withInput()->with('errors', $this->suratModel->errors());
            }
            return redirect()->to(site_url('surat'))->with('success','Surat berhasil ditambahkan.');
        }
        $data['title'] = 'Tambah Surat';
        return view('surat/form', $data);
    }

    public function edit($id = null)
    {
        $surat = $this->suratModel->find($id);
        if (!$surat) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound("Surat tidak ditemukan: $id");
        }

        if ($this->request->getMethod() === 'post') {
            $post = $this->request->getPost();
            $post['id'] = $id;
            if (! $this->suratModel->save($post)) {
                return redirect()->back()->withInput()->with('errors', $this->suratModel->errors());
            }
            return redirect()->to(site_url('surat'))->with('success','Surat berhasil diupdate.');
        }

        $data['title'] = 'Edit Surat';
        $data['surat'] = $surat;
        return view('surat/form', $data);
    }

    public function delete($id = null)
    {
        if ($id && $this->suratModel->delete($id)) {
            return redirect()->to(site_url('surat'))->with('success','Surat dihapus.');
        }
        return redirect()->to(site_url('surat'))->with('error','Gagal menghapus surat.');
    }

    public function view($id = null)
    {
        $surat = $this->suratModel->find($id);
        if (!$surat) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound("Surat tidak ditemukan: $id");
        }
        $data['title'] = 'Detail Surat';
        $data['surat'] = $surat;
        return view('surat/view', $data);
    }
}
