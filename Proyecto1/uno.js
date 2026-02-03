const respuestasCorrectas = {
    pregunta1: "A",
    pregunta2: "A",
    pregunta3: "B",
    pregunta4: "A",
    pregunta5: "B",
    pregunta6: "B",
    pregunta7: "C",
    pregunta8: "A",
    pregunta9: "D",
    pregunta10: "A"
};

document.getElementById("btnEnviar").addEventListener("click", function() {
    let score = 0;

    for (let i = 1; i <= 10; i++) {
        const pregunta = "pregunta" + i;
        const opciones = document.getElementsByName(pregunta);
        
        for (const opcion of opciones) {
            if (opcion.checked) {
                if (opcion.value === respuestasCorrectas[pregunta]) {
                    score++;
                }
            }
        }
    }

    const resultadoDiv = document.getElementById("resultado");
    resultadoDiv.style.display = "block";
    
    if (score >= 6) {
        resultadoDiv.style.color = "#00ff88";
        resultadoDiv.style.border = "2px solid #00ff88";
        resultadoDiv.style.background = "rgba(0, 255, 136, 0.1)";
        resultadoDiv.innerHTML = `¡EXCELENTE! APROBASTE <br> Puntaje: ${score} / 10`;
    } else {
        resultadoDiv.style.color = "#ff4d4d";
        resultadoDiv.style.border = "2px solid #ff4d4d";
        resultadoDiv.style.background = "rgba(255, 77, 77, 0.1)";
        resultadoDiv.innerHTML = `SIGUE ESTUDIANDO... <br> Puntaje: ${score} / 10`;
    }

    resultadoDiv.scrollIntoView({ behavior: 'smooth' });

    const nombreUsuario = localStorage.getItem('usuarioActivo') || 'Anónimo';

    const datosParaDB = new FormData();
    datosParaDB.append('usuario', nombreUsuario); 
    datosParaDB.append('puntuacion', score);

    fetch('guardar.php', {
        method: 'POST',
        body: datosParaDB
    })
    .then(respuesta => respuesta.text())
    .then(mensaje => {
        console.log(`Puntaje de ${nombreUsuario} enviado. Respuesta: ${mensaje}`);
        
        setTimeout(() => {
            window.location.href = "ranking.php";
        }, 2000);
    })
    .catch(error => {
        console.error("Error al guardar en la base de datos:", error);
    });
});