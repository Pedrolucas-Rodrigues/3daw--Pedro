<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>CRUD Camas - Albergue (Visualização)</title>
    <style>
        body { font-family: sans-serif; max-width: 650px; margin: 30px auto; padding: 0 15px; }
        form { background: #f4f4f4; padding: 15px; border-radius: 6px; margin-bottom: 20px; }
        input, select, button { padding: 8px; margin: 4px 0; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #ccc; padding: 8px; text-align: left; }
        th { background: #eee; }
    </style>
</head>
<body>

    <h2>🛏️ Controle de Camas do Albergue</h2>

    <!-- FORMULÁRIO -->
    <form>
        <input type="text" placeholder="Nº da Cama (ex: 01-A)" required>
        <input type="text" placeholder="Quarto (ex: Misto 1)" required>
        
        <select>
            <option value="Livre">Livre</option>
            <option value="Ocupada">Ocupada</option>
            <option value="Manutenção">Manutenção</option>
        </select>

        <button type="submit">Adicionar Cama</button>
    </form>

    <!-- LISTAGEM COM DADOS DE EXEMPLO -->
    <table>
        <thead>
            <tr>
                <th>Cama</th>
                <th>Quarto</th>
                <th>Status</th>
                <th>Ações</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>01-A</td>
                <td>Quarto Misto 1</td>
                <td><strong>Livre</strong></td>
                <td>
                    <a href="#">Editar</a> | 
                    <a href="#">Excluir</a>
                </td>
            </tr>
            <tr>
                <td>01-B</td>
                <td>Quarto Misto 1</td>
                <td><strong>Ocupada</strong></td>
                <td>
                    <a href="#">Editar</a> | 
                    <a href="#">Excluir</a>
                </td>
            </tr>
            <tr>
                <td>02-A</td>
                <td>Quarto Feminino</td>
                <td><strong>Manutenção</strong></td>
                <td>
                    <a href="#">Editar</a> | 
                    <a href="#">Excluir</a>
                </td>
            </tr>
        </tbody>
    </table>

</body>
</html>