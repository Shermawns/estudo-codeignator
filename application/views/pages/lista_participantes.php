<div class="row justify-content-center">
    <div class="col-md-11">
        
        <div class="text-center mb-5 p-4" style="background: var(--dc-blue); border: 8px solid var(--dc-yellow); box-shadow: 10px 10px 0px var(--dc-red);">
            <h2 style="font-family: 'Bungee'; color: white;">👁️ QUEM AINDA NÃO SURTOU?</h2>
            <p class="fw-bold text-warning mb-0">"Vejam só! Almas digitais que ainda mantêm a forma!" - Caine</p>
        </div>

        <div class="row g-4">
            <?php if(!empty($participantes)): ?>
                <?php foreach($participantes as $p): ?>
                    <div class="col-md-4">
                        <div class="card border-4 border-dark shadow-lg h-100" style="background-color: #eee; transform: rotate(<?= rand(-2, 2) ?>deg);">
                            <div class="card-header bg-danger text-white fw-bold border-bottom border-4 border-dark">
                                <?= strtoupper($p['nome']) ?>
                            </div>
                            <div class="card-body text-dark">
                                <p class="mb-1"><strong>Papel:</strong> <?= $p['papel'] ?></p>
                                <p class="mb-1"><strong>Nascimento:</strong> <?= date('d/m/Y', strtotime($p['data_nascimento'])) ?></p>
                                <p class="mb-1"><strong>Sanidade:</strong></p>
                                <div class="progress border border-2 border-dark" style="height: 20px;">
                                    <div class="progress-bar bg-warning" role="progressbar" style="width: <?= $p['sanidade'] ?>%;">
                                        <?= $p['sanidade'] ?>%
                                    </div>
                                </div>
                                <hr class="border-dark">
                                <small class="fst-italic">"<?= $p['medo'] ?>"</small>
                            </div>
                            <div class="card-footer bg-black text-center">
                                <code class="text-success">ID: <?= str_pad($p['id'], 5, '0', STR_PAD_LEFT) ?></code>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-12 text-center p-5 bg-dark border-3 border-warning border-dashed">
                    <h3 class="text-white">O CIRCO ESTÁ VAZIO...</h3>
                    <p class="text-danger">Ainda não capturamos nenhuma alucinação digital.</p>
                </div>
            <?php endif; ?>
        </div>

        <div class="text-center mt-5">
            <a href="<?= base_url('geral/cadastrar_usuario') ?>" class="btn btn-primary btn-lg border-dark border-3 fw-bold">
                ➕ CAPTURAR MAIS ALGUÉM
            </a>
        </div>

    </div>
</div>