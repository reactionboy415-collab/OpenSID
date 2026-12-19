<form action="{{ $form_action }}" method="POST" id="validasi" target="_blank">
	@csrf
	<div class="modal-body">
		<div class="row">
			<div class="col-md-12">
				<div class="box-header with-border">
					<h3 class="box-title">Identitas Penandatangan</h3>
				</div>
				@include('admin.layouts.components.ttd_pamong', ['pamong_ttd' => $pamong_ttd ?? []])
			</div>
		</div>
	</div>
	<div class="modal-footer">
		<button type="reset" class="btn btn-sm btn-danger btn-flat pull-left" data-dismiss="modal"><i class="fa fa-times"></i> Tutup</button>
		<button type="submit" class="btn btn-sm btn-primary btn-flat"><i class="fa fa-print"></i> Cetak</button>
	</div>
</form>
