<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Calculadora de IMC y Plan de Alimentación</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: #f4fdf6;
      color: #333;
      padding: 20px;
      margin: 0;
    }

    h1 {
      text-align: center;
      color: #2e7d32;
    }

    .card {
      background: white;
      padding: 20px;
      border-radius: 15px;
      box-shadow: 0 3px 8px rgba(0,0,0,0.1);
      max-width: 500px;
      margin: 20px auto;
    }

    label {
      font-weight: bold;
      color: #2e7d32;
    }

    input {
      width: 100%;
      padding: 10px;
      margin: 8px 0;
      border-radius: 8px;
      border: 1px solid #ccc;
    }

    button {
      width: 100%;
      padding: 12px;
      background: #ff9800;
      color: white;
      border: none;
      border-radius: 8px;
      cursor: pointer;
      font-weight: bold;
      font-size: 16px;
    }

    button:hover {
      background: #e68900;
    }

    .resultado {
      margin-top: 20px;
      padding: 15px;
      border-radius: 12px;
      background: #e8f5e9;
      display: none;
      animation: fadeIn 0.4s ease-in-out;
    }

    .resultado h3 {
      margin-top: 0;
      color: #2e7d32;
    }

    ul {
      padding-left: 20px;
    }

    ul li {
      margin: 5px 0;
    }

    .imagen-plan {
      width: 100%;
      max-height: 200px;
      object-fit: cover;
      border-radius: 12px;
      margin: 15px 0;
      box-shadow: 0 2px 6px rgba(0,0,0,0.1);
    }

    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(10px); }
      to { opacity: 1; transform: translateY(0); }
    }
  </style>
</head>
<body>

  <h1>🥦 Calculadora de IMC y Plan de Alimentación</h1>
  <div class="card">
    <label>Edad:</label>
    <input type="number" id="edad" placeholder="Ingresa tu edad">

    <label>Altura (cm):</label>
    <input type="number" id="altura" placeholder="Ej: 170">

    <label>Peso (kg):</label>
    <input type="number" id="peso" placeholder="Ej: 65">

    <button onclick="calcularIMC()">Calcular</button>

    <div class="resultado" id="resultado"></div>
  </div>

  <script>
    function calcularIMC() {
      let edad = document.getElementById("edad").value;
      let altura = document.getElementById("altura").value / 100;
      let peso = document.getElementById("peso").value;
      let resultadoDiv = document.getElementById("resultado");

      if (edad === "" || altura <= 0 || peso <= 0) {
        resultadoDiv.style.display = "block";
        resultadoDiv.innerHTML = "⚠️ Por favor ingresa todos los datos correctamente.";
        return;
      }

      let imc = (peso / (altura * altura)).toFixed(1);
      let mensaje = `<h3>Tu IMC es: ${imc}</h3>`;
      let imagen = "";

      if (imc < 18.5) {
        mensaje += "<p>➡️ Estás en <b>BAJO PESO</b>.</p>";
        imagen = "https://images.unsplash.com/photo-1572449043417-55f4685c9bb2?auto=format&fit=crop&w=900&q=60";
        mensaje += `
          <img class="imagen-plan" src="${imagen}" alt="Plan bajo peso">
          <p><b>Ejemplos de alimentación recomendada:</b></p>
          <ul>
            <li><b>Desayuno:</b> Avena con leche, plátano y mantequilla de maní.</li>
            <li><b>Almuerzo:</b> Pollo a la plancha + arroz integral + ensalada.</li>
            <li><b>Cena:</b> Pescado al horno + puré de papa + brócoli.</li>
            <li><b>Snack:</b> Yogur con frutos secos.</li>
            <li><b>Extra:</b> Batido de frutas con avena.</li>
          </ul>`;
      } else if (imc >= 18.5 && imc < 25) {
        mensaje += "<p>✅ Estás en <b>PESO NORMAL</b>.</p>";
        imagen = "https://images.unsplash.com/photo-1600891963933-73d62d1f91c8?auto=format&fit=crop&w=900&q=60";
        mensaje += `
          <img class="imagen-plan" src="${imagen}" alt="Plan peso normal">
          <p><b>Ejemplos de alimentación recomendada:</b></p>
          <ul>
            <li><b>Desayuno:</b> Pan integral con queso fresco + jugo natural.</li>
            <li><b>Almuerzo:</b> Salmón a la plancha + batata + brócoli.</li>
            <li><b>Cena:</b> Ensalada de atún con huevo duro y vegetales.</li>
            <li><b>Snack:</b> Manzana + puñado de nueces.</li>
            <li><b>Extra:</b> Yogur natural con avena y frutas.</li>
          </ul>`;
      } else if (imc >= 25 && imc < 30) {
        mensaje += "<p>⚠️ Estás en <b>SOBREPESO</b>.</p>";
        imagen = "https://images.unsplash.com/photo-1556911220-e15b29be8c25?auto=format&fit=crop&w=900&q=60";
        mensaje += `
          <img class="imagen-plan" src="${imagen}" alt="Plan sobrepeso">
          <p><b>Ejemplos de alimentación recomendada:</b></p>
          <ul>
            <li><b>Desayuno:</b> Avena con manzana rallada y canela.</li>
            <li><b>Almuerzo:</b> Filete de pescado + ensalada grande + batata.</li>
            <li><b>Cena:</b> Crema de calabacín + pollo a la plancha.</li>
            <li><b>Snack:</b> Licuado verde (espinaca, pepino, limón, manzana).</li>
            <li><b>Extra:</b> Yogur natural con frutos rojos.</li>
          </ul>`;
      } else {
        mensaje += "<p>🚨 Estás en <b>OBESIDAD</b>.</p>";
        imagen = "https://images.unsplash.com/photo-1576866209830-84ecf0b75e1f?auto=format&fit=crop&w=900&q=60";
        mensaje += `
          <img class="imagen-plan" src="${imagen}" alt="Plan obesidad">
          <p><b>Ejemplos de alimentación recomendada:</b></p>
          <ul>
            <li><b>Desayuno:</b> Infusión + tostada integral con aguacate y tomate.</li>
            <li><b>Almuerzo:</b> Pescado al horno + calabaza + ensalada.</li>
            <li><b>Cena:</b> Sopa de verduras + pechuga de pollo.</li>
            <li><b>Snack:</b> Zanahoria y apio con hummus.</li>
            <li><b>Extra:</b> Ensalada de espinaca, champiñones y aguacate.</li>
          </ul>`;
      }

      resultadoDiv.style.display = "block";
      resultadoDiv.innerHTML = mensaje;
    }
  </script>

</body>
</html>

