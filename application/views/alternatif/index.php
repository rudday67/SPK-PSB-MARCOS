<?php $this->load->view('layouts/header_admin'); ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 mb-0 text-gray-800">
            <i class="fas fa-users text-primary mr-2"></i>Data Alternatif
        </h1>
        <p class="text-muted mt-2">Kelola data alternatif penilaian</p>
    </div>
    <div>
        <button type="button" class="btn btn-success btn-sm" data-toggle="modal" data-target="#importModal">
            <i class="fas fa-file-excel mr-2"></i> Import Data
        </button>

        <a href="<?= base_url('Alternatif/create'); ?>" class="btn btn-primary btn-sm">
            <i class="fas fa-plus mr-2"></i> Tambah Data
        </a>
    </div>
</div>

<?= $this->session->flashdata('message'); ?>

<div class="card shadow mb-4">
    <div class="card-header bg-white py-3 border-bottom">
        <h6 class="m-0 font-weight-bold text-primary">
            <i class="fas fa-table mr-2"></i>Daftar Data Alternatif
        </h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">
           <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                <thead class="bg-light">
                    <tr align="center">
                        <th width="5%" class="py-3">No</th>
                        <th class="py-3">Nama Alternatif</th>
                        <th width="15%" class="text-center py-3">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                        $no=1;
                        foreach ($list as $data => $value) {
                    ?>
                    <tr align="center" class="border-bottom">
                        <td class="align-middle"><?= $no ?></td>
                        <td class="align-middle" align="left"><?php echo $value->nama ?></td>
                        <td class="text-center align-middle">
                            <div class="d-flex justify-content-center">
                                <a data-toggle="tooltip" data-placement="bottom" title="Edit Data" href="<?=base_url('Alternatif/edit/'.$value->id_alternatif)?>" class="btn btn-sm btn-circle btn-outline-primary mr-2"><i class="fas fa-pencil-alt"></i></a>
                                <a data-toggle="tooltip" data-placement="bottom" title="Hapus Data" href="<?=base_url('Alternatif/destroy/'.$value->id_alternatif)?>" onclick="return confirm ('Apakah anda yakin untuk meghapus data ini')" class="btn btn-sm btn-circle btn-outline-danger"><i class="fas fa-trash"></i></a>
                            </div>
                        </td>
                    </tr>
                    <?php
                        $no++;
                        }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="modal fade" id="importModal" tabindex="-1" role="dialog" aria-labelledby="importModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="importModalLabel">Import Data Alternatif</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <?= form_open_multipart('Alternatif/import'); ?>
        <div class="modal-body">
          <div class="form-group">
            <label for="file">Pilih file Excel atau CSV</label>
            <input type="file" name="file" class="form-control-file" required>
            <small class="form-text text-muted">Pastikan file berformat .xls, .xlsx, atau .csv</small>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-primary">Upload</button>
        </div>
      <?= form_close(); ?>
    </div>
  </div>
</div>

<?php $this->load->view('layouts/footer_admin'); ?>