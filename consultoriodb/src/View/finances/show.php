<div style="max-width:720px;margin-bottom:18px;">
    <h2>Pago <?= !empty($payment['comprobante_num']) ? (' - ' . htmlspecialchars($payment['comprobante_num'])) : '' ?></h2>
    <div style="margin-bottom:12px;">
    <?php
        // Mostrar información detallada del paciente de forma amigable
        $pname = $payment['paciente_nombre'] ?? null;
        $pdoc = $payment['paciente_documento'] ?? null;
        $pphone = $payment['paciente_movil'] ?? $payment['paciente_telefono'] ?? null;
        $pemail = $payment['paciente_email'] ?? null;
    ?>
    <div style="margin-bottom:8px;padding:12px;border-radius:8px;background:#fff;border:1px solid #eef3fb;">
        <div style="font-size:1.05rem;font-weight:700;">Paciente: 
            <?php if ($pname): ?>
                <a href="?r=patients_show&id=<?=urlencode($payment['paciente_id'] ?? '')?>" style="text-decoration:none;color:#111"><?=htmlspecialchars($pname)?></a>
            <?php else: ?>
                <span style="color:#666">(sin nombre registrado)</span>
            <?php endif; ?>
        </div>
        <div style="margin-top:6px;color:#555;font-size:0.95rem">
            <?php if ($pdoc): ?><div><strong>CI/RIF:</strong> <?=htmlspecialchars($pdoc)?></div><?php endif; ?>
            <?php if ($pphone): ?><div><strong>Teléfono:</strong> <?=htmlspecialchars($pphone)?></div><?php endif; ?>
            <?php if ($pemail): ?><div><strong>Email:</strong> <?=htmlspecialchars($pemail)?></div><?php endif; ?>
        </div>
    </div>
        <p><strong>Monto:</strong> <?=htmlspecialchars(number_format((float)($payment['monto'] ?? 0),2,',','.'))?></p>
        <p><strong>Método:</strong> <?=htmlspecialchars($payment['metodo'] ?? '')?></p>
        <p><strong>Fecha pago:</strong> <?=htmlspecialchars($payment['fecha_pago'] ?? '')?></p>
        <?php if (!empty($payment['tratamiento_nombre'])): ?>
            <p><strong>Tratamiento:</strong> <?=htmlspecialchars($payment['tratamiento_nombre'])?></p>
        <?php elseif (!empty($payment['cita_fecha'])): ?>
            <p><strong>Cita:</strong> <?=htmlspecialchars($payment['cita_fecha'])?></p>
        <?php endif; ?>
        <?php if (!empty($payment['comprobante_num'])): ?>
            <div style="margin-top:12px;padding:12px;border-radius:8px;background:#fff;border:1px solid #eef3fb;">
                <strong> <?=htmlspecialchars(ucfirst($payment['comprobante_tipo'] ?? 'Comprobante'))?> Nº <?=htmlspecialchars($payment['comprobante_num'])?></strong>
                <pre style="white-space:pre-wrap;margin-top:8px;"><?=htmlspecialchars($payment['comprobante_text'] ?? '')?></pre>
            </div>
        <?php endif; ?>
    </div>
    <div>
        <a class="nav-pill" href="?r=finances_edit&id=<?=urlencode($payment['id'])?>">Editar</a>
        <a class="nav-pill" href="?r=finances">Volver</a>
    </div>
</div>
