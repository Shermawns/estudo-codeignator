<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="text-center mb-4 p-3" style="background: var(--dc-yellow); border: 5px solid #000; transform: rotate(-1deg);">
            <h2 style="font-family: 'Bungee'; color: #000;">📝 FORMULÁRIO DE ENTRADA VITALÍCIA</h2>
            <p class="mb-0 fw-bold">"Por favor, preencha tudo! Ou eu escolherei por você..." - Caine</p>
        </div>

        <div class="card border-5 border-dark shadow-lg">
            <div class="card-body p-5" style="background-color: #f8f9fa;">
                <form action="<?= site_url('user/store') ?>" method="POST">

                    <div class="mb-4">
                        <label class="form-label fw-bold text-danger">NOME DO PERSONAGEM (OU O QUE RESTOU DELE):</label>
                        <input type="text" name="nome" class="form-control border-3 border-dark p-3" placeholder="Ex: Pomni, Jax, Alucinação #42..." required>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-4">
                            <label class="form-label fw-bold text-primary">DATA DE "NASCIMENTO" NA REALIDADE:</label>
                            <input type="date" name="data_nascimento" class="form-control border-3 border-dark p-3" required>
                        </div>

                        <div class="col-md-6 mb-4">
                            <label class="form-label fw-bold text-primary">FUNÇÃO NO ESPETÁCULO:</label>
                            <select name="papel" class="form-select border-3 border-dark p-3" required>
                                <option value="" selected disabled>Escolha seu destino...</option>
                                <option value="boboneco">Boboneco de Pano</option>
                                <option value="coelho">Coelho Sarcástico</option>
                                <option value="peca_xadrez">Peça de Xadrez Depressiva</option>
                                <option value="fita_metrica">Fita Métrica Humana</option>
                                <option value="alucinacao">Mera Alucinação do Caine</option>
                            </select>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold text-warning d-block">NÍVEL DE SANIDADE ATUAL:</label>
                        <input type="range" name="sanidade" class="form-range" min="0" max="100" step="1" id="sanidadeRange">
                        <div class="d-flex justify-content-between small fw-bold">
                            <span>0% (Abstraído)</span>
                            <span>50% (Rindo do nada)</span>
                            <span>100% (Novo aqui)</span>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold text-dark">DESCREVA SEU MAIOR MEDO (PARA FINS DE ENTRETENIMENTO):</label>
                        <textarea name="medo" class="form-control border-3 border-dark" rows="3" placeholder="Ex: Centopéias digitais, portas sem saída..."></textarea>
                    </div>

                    <div class="d-flex gap-3 mt-5">
                        <a href="<?= base_url("geral/desistir") ?>" class="btn btn-outline-dark btn-lg border-3 fw-bold w-50">
                            DESISTIR (IMPOSSÍVEL)
                        </a>
                        <button type="submit" class="btn btn-danger btn-lg border-dark border-3 fw-bold w-50 shadow">
                            ASSINAR CONTRATO ETERNO
                        </button>
                    </div>

                </form>
            </div>

            <div class="card-footer bg-black p-2">
                <marquee class="text-success" scrollamount="10">
                    ERRO: O BOTÃO DE CANCELAR NÃO FOI PROGRAMADO // TODOS OS DADOS PERTENCEM AO CAINE // DIVIRTA-SE // NÃO OLHE PARA O VAZIO
                </marquee>
            </div>
        </div>
    </div>
</div>

<style>
    /* Estilo para deixar os inputs mais "quadrados" e cartoon */
    .form-control,
    .form-select {
        border-radius: 0 !important;
    }

    .form-control:focus,
    .form-select:focus {
        border-color: var(--dc-blue) !important;
        box-shadow: 5px 5px 0px var(--dc-yellow);
    }

    /* Estilizando o Range de Sanidade */
    .form-range::-webkit-slider-thumb {
        background: var(--dc-red);
        border: 2px solid black;
    }
</style>