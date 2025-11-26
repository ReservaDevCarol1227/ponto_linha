const form = document.getElementById('project');
const resultDiv = document.getElementById('result');
const saveBtn = document.getElementById('open-save');
const popupSave = document.getElementById('popup-save');
const formSave = document.getElementById('popup-form');

const hooks = {
  "3.0": { corr: 2, pbx: 2, pb: 4, mpa: 5.5, pa: 7.5, pad: 10.5 },
  "3.5": { corr: 2.5, pbx: 2.5, pb: 4.5, mpa: 6, pa: 8, pad: 11 },
  "4.0": { corr: 3, pbx: 3, pb: 5, mpa: 6.5, pa: 8.5, pad: 11.5 },
  "4.5": { corr: 3.5, pbx: 3.5, pb: 5.5, mpa: 7, pa: 9, pad: 12 },
  "5.0": { corr: 8, pbx: 8, pb: 10, mpa: 11.5, pa: 13.5, pad: 16.5 },
  "5.5": { corr: 8.5, pbx: 8.5, pb: 10.5, mpa: 12, pa: 14, pad: 17 },
  "6.0": { corr: 9, pbx: 9, pb: 11, mpa: 12.5, pa: 14.5, pad: 17.5 },
  "6.5": { corr: 9.5, pbx: 9.5, pb: 11.5, mpa: 13, pa: 15, pad: 18 }
};

const time = { corr: 2, pbx: 3, pb: 5, mpa: 7, pa: 9, pad: 11 };

// Cálculo do projeto
if (form) {
  form.addEventListener('submit', (e) => {
    e.preventDefault();

    const data = {
      corr: parseInt(form.corr.value) || 0,
      pbx: parseInt(form.pbx.value) || 0,
      pb: parseInt(form.pb.value) || 0,
      mpa: parseInt(form.mpa.value) || 0,
      pa: parseInt(form.pa.value) || 0,
      pad: parseInt(form.pad.value) || 0,
      hook: form.crochet_hook.value
    };

    const totalTime = Object.keys(time).reduce((sum, type) => sum + (data[type] * time[type]), 0);

    const hour = Math.floor(totalTime / 3600);
    const minute = Math.floor((totalTime % 3600) / 60);
    const second = totalTime % 60;

    const hookData = hooks[data.hook];
    const cm = hookData
      ? Object.keys(hookData).reduce((total, type) => total + (data[type] * hookData[type]), 0)
      : 0;

    const meters = cm / 100;

    resultDiv.innerHTML = `
      <h3>Resultado:</h3>
      <p><strong>Tempo estimado:</strong> ${hour}h ${minute}min ${second}s</p>
      <p><strong>Comprimento estimado:</strong> ${meters.toFixed(2)} metros</p>
    `;

    Object.assign(form.dataset, {
      time: `${hour}h ${minute}min ${second}s`,
      hook: data.hook,
      meters: meters.toFixed(2)
    });

    saveBtn.style.display = "inline-block";
  });
}

// Abrir modal
if (saveBtn) {
  saveBtn.addEventListener('click', () => popupSave.showModal());
}

// Salvar projeto
formSave.addEventListener('submit', async (e) => {
  e.preventDefault();

  const name = document.getElementById('popup-name').value.trim();
  if (!name) return alert("Digite o nome do projeto.");

  const data = new FormData();
  data.append("name", name);
  data.append("time", form.dataset.time);
  data.append("hook", form.dataset.hook);
  data.append("meters", form.dataset.meters);

  try {
    const res = await fetch("/ponto_linha/src/controllers/save_project.php", {
      method: "POST",
      body: data,
      credentials: "same-origin"
    });

    const result = await res.json();

    if (result.error) throw new Error(result.error);

    alert(result.message);
    popupSave.close();
    formSave.reset();
    window.location.href = "/ponto_linha/src/views/projects.php";

  } catch (err) {
    console.error("Erro ao salvar:", err);
    alert("Erro ao salvar o projeto.");
  }
});

function closePopup() {
  popupSave.close();
}