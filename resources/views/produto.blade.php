<!DOCTYPE html>
<html>
<head>
    <title>Cadastrar Produto</title>
</head>
<body>
    <h1>Cadastrar Produto para Leilão</h1>

    <form method="POST" action="{{ route('produto.store') }}">
        @csrf
        <label>Nome:</label><br>
        <input type="text" name="nome" required><br><br>

        <label>Descrição:</label><br>
        <textarea name="descricao" required></textarea><br><br>

        <label>Preço Inicial:</label><br>
        <input type="number" name="preco_inicial" step="0.01" required><br><br>

        <label>Data Limite:</label><br>
        <input type="date" name="data_limite" required><br><br>

        <button type="submit">Salvar Produto</button>
    </form>
</body>
</html>
