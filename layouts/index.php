<?php include('header.php'); ?>
<body>
    <div class="container-fluid main-container d-flex align-items-center justify-content-center" style="min-height: 100vh; background: linear-gradient(135deg, #050F1B, #0F3245)";
">
        <div class="content-wrapper text-center p-5" style="background: linear-gradient(135deg, #FFE6C7, #8E9494); border-radius: 15px; box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.1); max-width: 600px;">
            <h1 class="title text-primary mb-3">Descubra vosso signo</h1>
            <p class="subtitle text-muted mb-4">🌘👄🌘</p>

            <form id="signo-form" method="POST" action="show_zodiac_sign.php">
                <div class="form-group">
                    <label for="data_nascimento" class="form-label text-secondary">Nascido em?</label>
                    <input type="date" class="form-control" id="data_nascimento" name="data_nascimento" required>
                </div>
                <button type="submit" class="btn btn-primary mt-4 w-100">Enviar</button>
            </form>

            <footer class="footer mt-5">
                <p class="text-muted">Desenvolvido por: Ton </p>
            </footer>
        </div>
    </div>
</body>