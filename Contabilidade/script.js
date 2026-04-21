let gastos = [];

// carregar ao abrir
document.addEventListener("DOMContentLoaded", () => {
    carregarDados();
    renderizarLista();
});

// adicionar gasto
document.getElementById("formGasto").addEventListener("submit", (e) => {
    e.preventDefault();

    const descricao = document.getElementById("descricao").value;
    const valor = parseFloat(document.getElementById("valor").value);
    const categoria = document.getElementById("categoria").value;

    // validação
    if (descricao === "" || isNaN(valor) || categoria === "") {
        alert("Preencha todos os campos corretamente!");
        return;
    }

    const gasto = {
        descricao,
        valor,
        categoria
    };

    gastos.push(gasto);

    salvarDados();
    renderizarLista();

    // limpar campos
    document.getElementById("descricao").value = "";
    document.getElementById("valor").value = "";
    document.getElementById("categoria").value = "";
});

// renderizar lista
function renderizarLista() {
    const lista = document.getElementById("listaGastos");
    lista.innerHTML = "";

    const filtro = document.getElementById("filtro").value;

    let gastosFiltrados = gastos;

    // filtro com switch
    switch (filtro) {
        case "Alimentação":
        case "Transporte":
        case "Lazer":
            gastosFiltrados = gastos.filter(g => g.categoria === filtro);
            break;
        case "Todos":
        default:
            break;
    }

    gastosFiltrados.forEach((gasto, index) => {
        const li = document.createElement("li");

        li.innerHTML = `
            ${gasto.descricao} - R$ ${gasto.valor} (${gasto.categoria})
            <button onclick="removerGasto(${index})">Remover</button>
        `;

        lista.appendChild(li);
    });

    calcularTotal();
}

// remover gasto
function removerGasto(index) {
    gastos.splice(index, 1);
    salvarDados();
    renderizarLista();
}

// calcular total
function calcularTotal() {
    const total = gastos.reduce((soma, gasto) => soma + gasto.valor, 0);
    document.getElementById("total").innerText = total.toFixed(2);
}

// salvar no localStorage
function salvarDados() {
    localStorage.setItem("gastos", JSON.stringify(gastos));
}

// carregar do localStorage
function carregarDados() {
    const dados = localStorage.getItem("gastos");
    if (dados) {
        gastos = JSON.parse(dados);
    }
}

// evento de filtro
document.getElementById("filtro").addEventListener("change", renderizarLista);