<div class="row justify-content-center align-items-center" style="min-height: 70vh;">
    <div class="col-md-8 text-center">
        
        <h1 class="dc-logo mb-5" style="font-size: 5rem; animation: glitch 0.3s infinite;">
            ERRO FATAL!
        </h1>

        <div class="p-5" style="background: var(--dc-red); border: 10px solid #000; box-shadow: 20px 20px 0px var(--dc-blue); transform: rotate(2deg);">
            <h2 style="font-family: 'Bungee'; color: var(--dc-yellow); text-shadow: 4px 4px 0px #000;">
                NÃO É POSSÍVEL DESISTIR!
            </h2>
            
            <div class="my-4">
                <img src="https://ih1.redbubble.net/image.5310601360.5791/bg,f8f8f8-flat,750x,075,f-pad,750x1000,f8f8f8.u1.jpg" 
                     alt="Caine Olhando" 
                     class="img-fluid" 
                     style="width: 250px; filter: drop-shadow(5px 5px 0px #000);">
            </div>

            <p class="fs-3 fw-bold text-white" style="font-family: 'Courier Prime';">
                "Hahaha! Você achou que havia uma saída? <br>
                Sua mente digital agora pertence ao espetáculo!"
            </p>

            <div class="alert bg-black text-success border-0 mt-4" style="font-family: 'Courier Prime';">
                <code>> ACESSO NEGADO: PORTA_SAIDA_DELETADA</code><br>
                <code>> STATUS: PARTICIPANTE_ABSTRAINDO...</code>
            </div>

            <a href="<?= base_url('geral/cadastrar_usuario') ?>" 
               class="btn btn-yellow btn-lg mt-3 border-dark border-4 fw-bold p-3 w-100"
               style="background: var(--dc-yellow); color: black;">
               VOLTAR PARA O FORMULÁRIO (É SUA ÚNICA OPÇÃO)
            </a>
        </div>

    </div>
</div>

<style>
    /* Animação de tremor violento para a página de erro */
    body {
        animation: shake 0.1s infinite;
        background-color: #000 !important;
    }

    .dc-logo {
        text-shadow: 5px 5px var(--dc-blue), -5px -5px var(--dc-purple) !important;
    }

    @keyframes glitch {
        0% { transform: translate(0); }
        20% { transform: translate(-5px, 5px); }
        40% { transform: translate(-5px, -5px); }
        60% { transform: translate(5px, 5px); }
        80% { transform: translate(5px, -5px); }
        100% { transform: translate(0); }
    }
</style>