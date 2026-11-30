<input type="hidden" name="diag_step_id" value="{{ $stepId }}">
<input type="hidden" name="diag_step_type" value="{{ $stepType }}">
<input type="hidden" name="diag_step_label" value="{{ $stepLabel }}">
@if(!empty($cabangSelector))
<input type="hidden" name="diag_cabang_nama" value="{{ $defaultCabangNama ?? '' }}" data-diag-cabang-selector="{{ $cabangSelector }}">
@endif
