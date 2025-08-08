<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="estilo.css">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.3/dist/leaflet.css"/>
</head>
<body>
    <div id="app">
        <div id="mapa"></div>
        <div id="topo">
            <input type="text" placeholder="Digite o endereço de partida" id="endereco-partida">
            <input type="text" placeholder="Digite o endereço de destino" id="endereco-destino">
        </div>
        <div id="rodape">
            
            <button id="definir_rota">Definir Rota</button>
        </div>
    </div>
    
    <!-- Lib do Leaflet JS -->
  <script src="https://unpkg.com/leaflet@1.9.3/dist/leaflet.js"></script>
  <script>
    
    const map = L.map('mapa').setView([-22.676605, -43.293814], 12);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
      attribution: '© OpenStreetMap contributors'
    }).addTo(map);

    L.marker([-22.676605, -43.293814])
      .addTo(map)
      .bindPopup("Você está aqui!")
      .openPopup();

    var marker = L.marker([-22.697488, -43.291017]).addTo(map);

    var circle = L.circle([-22.676605, -43.293814], {
    color: 'red',
    fillColor: '#f03',
    fillOpacity: 0.25,
    radius: 1000
}).addTo(map);
  </script>
</body>
</html>