
  const CODIGO_VALIDO = "Awshg3871"; // você pode alterar esse código
  function validarFormulario() {
    const cpf = document.querySelector('[name="cpf"]').value;
    const codigo = document.getElementById('codigo').value;
  
    if (cpf.length < 11) {
      alert('CPF inválido!');
      return false;
    }
  
    if (codigo !== CODIGO_VALIDO) {
      alert('Código de validação incorreto!');
      return false;
    }
  
    return true;
}

function toggleExperiencia() {
  const select = document.getElementById('tem_experiencia');
  const campos = document.getElementById('campos_experiencia');
  campos.style.display = select.value === 'sim' ? 'block' : 'none';
}
