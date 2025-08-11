<body>

    <h3>
        <a href="<?php echo $_SESSION['home'] ?>" tittle="Inicio">Inicio</a> <span>| Contacto</span>
    </h3>

    <h2>Conecta con otros fans!</h2>
    <form id="hp-form" action="procesar.php" method="POST" novalidate>
        <!--Campo nome-->
        <div class="form-group">
            <label for="nome">Nome:</label>
            <input type="text" name="nome" id="nome" required>
            <div class="error" id="nomeError"></div>
        </div>
        <!--Campo apelidos-->
        <div class="form-group">
            <label for="apelidos">Apelidos:</label>
            <input type="text" name="apelidos" id="apelidos" required>
            <div class="error" id="apelidosError"></div>
        </div>
        <!--Campo telefono-->
        <div class="form-group">
            <label for="telefono">Teléfono:</label>
            <input type="tel" name="telefono" id="telefono" required>
            <div class="error" id="telefonoError"></div>
        </div>
        <!--Campo email-->
        <div class="form-group">
            <label for="email">Email:</label>
            <input type="email" name="email" id="email" required>
            <div class="error" id="emailError"></div>
        </div>
        <!--Selector qué casa-->
        <div class="form-group">
            <label for="casa">Casa:</label>
            <select name="casa" id="casa" required>
                <option value="">--Selecciona--</option>
                <option value="Griffindor">Griffindor</option>
                <option value="Hufflepuff">Hufflepuff</option>
                <option value="Slythering">Slythering</option>
                <option value="Ravenclaw">Ravenclaw</option>
            </select>
            <div class="error" id="casaError"></div>
        </div>

        <button type="submit">Enviar solicitude</button>
    </form>

    <script src="/public/js/validation.js"></script>
</body>