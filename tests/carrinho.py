import json
import os
from pathlib import Path
import subprocess
import tempfile
import unittest

RAIZ = Path(__file__).resolve().parents[1]
PHP = os.environ.get('PHP_BIN', '/opt/lampp/bin/php')


class CarrinhoTest(unittest.TestCase):
    def enviar(self, dados):
        with tempfile.TemporaryDirectory() as pasta:
            codigo = '''<?php
session_save_path($argv[1]);
session_id('teste-carrinho');
session_start();
$_SESSION = ['cadastro_concluido' => true, 'quantidade_carrinho' => 3, 'carrinho' => [
    1 => ['nome' => 'Ração', 'img_url' => '', 'preco' => '10.25', 'quantidade' => 2, 'quantidade_disponivel' => 5],
    2 => ['nome' => 'Petisco', 'img_url' => '', 'preco' => '3.50', 'quantidade' => 1, 'quantidade_disponivel' => 4]
]];
session_write_close();
$_SERVER['REQUEST_METHOD'] = 'POST';
$_POST = json_decode($argv[2], true);
register_shutdown_function(function () {
    file_put_contents(session_save_path() . '/resultado.json', json_encode($_SESSION));
});
require 'carrinho.php';
'''
            arquivo = Path(pasta) / 'requisicao.php'
            arquivo.write_text(codigo)
            resposta = subprocess.run([PHP, str(arquivo), pasta, json.dumps(dados)], cwd=RAIZ / 'back-end/paginas', capture_output=True, text=True, check=True)
            if 'finalizar_compra' in dados:
                return json.loads((Path(pasta) / 'resultado.json').read_text()).get('compra-finalizada')
            self.assertTrue(resposta.stdout.startswith('{'), 'A resposta POST deve ser JSON')
            return json.loads(resposta.stdout)

    def test_finalizar_selecionados(self):
        compra = self.enviar({'finalizar_compra': '1', 'atualizar_resumo': '1', 'produtos_selecionados': ['1', '1', '999'], 'preco': '0.01', 'total_pago': '0.01'})
        self.assertIsNotNone(compra)
        self.assertEqual(len(compra['itens']), 1)
        self.assertEqual(compra['itens'][0]['id_produto'], 1)
        self.assertEqual(compra['itens'][0]['quantidade'], 2)
        self.assertEqual(compra['itens'][0]['preco_unitario'], '10.25')
        self.assertEqual(compra['itens'][0]['subtotal'], '20.50')
        self.assertEqual(compra['total_pago'], '20.50')
        self.assertEqual(compra['valor_frete'], '0.00')

    def test_finalizar_todos(self):
        compra = self.enviar({'finalizar_compra': '1', 'produtos_selecionados': ['1', '2']})
        self.assertIsNotNone(compra)
        self.assertEqual(len(compra['itens']), 2)
        self.assertEqual(compra['total_pago'], '24.00')

    def test_finalizar_sem_selecao(self):
        self.assertIsNone(self.enviar({'finalizar_compra': '1'}))

    def test_selecao_parcial(self):
        resultado = self.enviar({'atualizar_resumo': '1', 'produtos_selecionados': ['2', '2', '999']})
        self.assertEqual(resultado['resumo'], {'quantidade': 1, 'valor_formatado': '3,50'})

    def test_selecao_vazia(self):
        resultado = self.enviar({'atualizar_resumo': '1'})
        self.assertEqual(resultado['resumo'], {'quantidade': 0, 'valor_formatado': '0,00'})

    def test_quantidade(self):
        resultado = self.enviar({'atualizar_quantidade': '1', 'id_produto': '1', 'quantidade': '5', 'produtos_selecionados': ['1']})
        self.assertTrue(resultado['sucesso'])
        self.assertEqual(resultado['contador'], 6)
        self.assertEqual(resultado['quantidade'], 5)
        self.assertEqual(resultado['subtotal'], '51,25')
        self.assertEqual(resultado['resumo'], {'quantidade': 5, 'valor_formatado': '51,25'})

    def test_quantidades_invalidas(self):
        for quantidade in ['0', '-1', '6']:
            with self.subTest(quantidade=quantidade):
                resultado = self.enviar({'atualizar_quantidade': '1', 'id_produto': '1', 'quantidade': quantidade})
                self.assertFalse(resultado['sucesso'])
                self.assertEqual(resultado['quantidade'], 2)
                self.assertEqual(resultado['contador'], 3)

    def test_produto_inexistente(self):
        resultado = self.enviar({'atualizar_quantidade': '1', 'id_produto': '999', 'quantidade': '1'})
        self.assertFalse(resultado['sucesso'])
        self.assertEqual(resultado['contador'], 3)


if __name__ == '__main__':
    unittest.main()
