<?php
$payment = $payment ?? null;
$patients = $patients ?? [];
$csrf = $csrf ?? '';
$action = $action ?? '';
?>
<div style="max-width:720px;margin-bottom:18px;">
    <h2><?= $payment ? 'Editar pago' : 'Registrar pago' ?></h2>
    <form method="post" action="?r=<?=htmlspecialchars($action)?>">
        <input type="hidden" name="csrf_token" value="<?=htmlspecialchars($csrf)?>">
        <?php if ($payment): ?>
            <input type="hidden" name="id" value="<?=htmlspecialchars($payment['id'])?>">
        <?php endif; ?>

        <div class="field">
            <label>Paciente</label>
            <select name="paciente_id" required>
                <option value="">-- seleccionar --</option>
                <?php foreach ($patients as $pt): ?>
                    <option value="<?=htmlspecialchars($pt['id'])?>" <?=($payment && $payment['paciente_id']==$pt['id'])?'selected':''?>><?=htmlspecialchars($pt['nombre'])?></option>
                <?php endforeach; ?>
            </select>
        </div>

            <div class="field">
                <label>Vincular a</label>
                <div style="display:flex;gap:8px;align-items:center;">
                    <select name="cita_id">
                        <option value="">-- seleccionar cita (opcional) --</option>
                        <?php foreach (($appointments ?? []) as $a): ?>
                            <option value="<?=htmlspecialchars($a['id'])?>" <?=($payment && ($payment['cita_id'] ?? '')==$a['id'])?'selected':''?>>ID <?=htmlspecialchars($a['id'])?> — <?=htmlspecialchars($a['fecha'])?> — <?=htmlspecialchars($a['paciente_nombre'] ?? ($a['paciente_name'] ?? '(sin paciente)'))?></option>
                        <?php endforeach; ?>
                    </select>
                    <select name="tratamiento_id">
                        <option value="">-- seleccionar tratamiento (opcional) --</option>
                        <?php foreach (($treatments ?? []) as $t): ?>
                            <option value="<?=htmlspecialchars($t['id'])?>" data-price="<?=htmlspecialchars($t['precio'] ?? 0)?>" <?=($payment && ($payment['tratamiento_id'] ?? '')==$t['id'])?'selected':''?>><?=htmlspecialchars($t['nombre'])?> — <?=htmlspecialchars(number_format((float)($t['precio'] ?? 0),2,',','.'))?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

        <div class="field">
            <label>Monto</label>
            <input type="text" name="monto" required value="<?=htmlspecialchars($payment['monto'] ?? '')?>" placeholder="0.00">
        </div>

        <div class="field">
            <label>Método</label>
            <select name="metodo">
                <?php $methods = ['pago movil','transferencia','efectivo','divisa']; ?>
                <?php foreach ($methods as $m): ?>
                    <option value="<?=htmlspecialchars($m)?>" <?=($payment && ($payment['metodo']??'')==$m)?'selected':''?>><?=htmlspecialchars(ucfirst($m))?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="field">
            <label><input type="checkbox" name="is_insurance" value="1" <?=($payment && !empty($payment['is_insurance']))?'checked':''?>> Pagado por seguro</label>
            <input type="text" name="insurance_company" placeholder="Nombre compañía (opcional)" value="<?=htmlspecialchars($payment['insurance_company'] ?? '')?>">
        </div>

        <div class="field">
            <label>Fecha pago</label>
            <input type="datetime-local" name="fecha_pago" value="<?= $payment && !empty($payment['fecha_pago']) ? date('Y-m-d\TH:i', strtotime($payment['fecha_pago'])) : '' ?>">
        </div>

        <div style="display:flex;gap:8px;">
            <button class="btn btn--primary" type="submit"><?= $payment ? 'Guardar' : 'Registrar' ?></button>
            <a class="btn-secondary" href="?r=finances">Cancelar</a>
        </div>
    </form>
</div>

<script>
// mostrar/ocultar campos de seguro si se marca
document.addEventListener('DOMContentLoaded', function(){
    var checkbox = document.querySelector('input[name="is_insurance"]');
    if (!checkbox) return;
    var companyField = document.querySelector('input[name="insurance_company"]');
    function toggle(){ companyField.style.display = checkbox.checked ? 'block' : 'none'; }
    checkbox.addEventListener('change', toggle);
    toggle();
});

// Autocompletar monto cuando se selecciona una cita o tratamiento
document.addEventListener('DOMContentLoaded', function(){
    var citaSel = document.querySelector('select[name="cita_id"]');
    var tratSel = document.querySelector('select[name="tratamiento_id"]');
    var montoInput = document.querySelector('input[name="monto"]');
    if (!montoInput) return;

    function setMontoFromTreatment() {
        if (!tratSel) return;
        var opt = tratSel.options[tratSel.selectedIndex];
        var price = opt ? opt.getAttribute('data-price') : null;
        if (price && (!citaSel || !citaSel.value)) { // solo si no hay cita seleccionada
            montoInput.value = parseFloat(price).toFixed(2).replace('.',',');
        }
    }

    if (citaSel) {
        citaSel.addEventListener('change', function(){
            var id = citaSel.value;
            if (!id) {
                // si se deselecciona la cita, intentar autocompletar desde tratamiento
                setMontoFromTreatment();
                return;
            }
            fetch('?r=finances_cita_total&id=' + encodeURIComponent(id), {credentials: 'same-origin'})
                .then(function(res){ return res.json(); })
                .then(function(data){
                    if (data && data.ok) {
                        var val = parseFloat(data.total || 0).toFixed(2);
                        // mostrar con coma decimal para la entrada
                        montoInput.value = val.replace('.',',');
                    } else {
                        setMontoFromTreatment();
                    }
                }).catch(function(){ setMontoFromTreatment(); });
        });
    }

    if (tratSel) {
        tratSel.addEventListener('change', function(){
            // si hay cita seleccionada, preferimos el monto de la cita
            if (citaSel && citaSel.value) return;
            setMontoFromTreatment();
        });
    }
    // run initial
    setMontoFromTreatment();
});
</script>
