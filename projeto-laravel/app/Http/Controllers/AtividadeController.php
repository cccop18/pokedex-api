<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AtividadeController extends Controller
{
    // Questão 1
    public function ex1() {
        return "Olá, meu nome é Arthur";
    }

    // Questão 2
    public function ex2() {
        $a = 10;
        $b = 5;
        return "Soma: " . ($a + $b) . " | Subtração: " . ($a - $b) .
               " | Multiplicação: " . ($a * $b) . " | Divisão: " . ($a / $b);
    }

    // Questão 3
    public function ex3() {
        $idade = 20;
        if ($idade >= 18) {
            return "Maior de idade";
        } else {
            return "Menor de idade";
        }
    }

    // Questão 4
    public function ex4() {
        $nota = 8;
        if ($nota >= 7) return "Aprovado";
        elseif ($nota >= 5) return "Recuperação";
        else return "Reprovado";
    }

    // Questão 5
    public function ex5() {
        $resultado = "";
        for ($i = 1; $i <= 10; $i++) {
            $resultado .= "$i ";
        }
        return $resultado;
    }

    // Questão 6
    public function ex6() {
        $i = 0;
        $resultado = "";
        while ($i <= 20) {
            if ($i % 2 == 0) $resultado .= "$i ";
            $i++;
        }
        return $resultado;
    }

    // Questão 7
    public function ex7() {
        $nomes = ['Arthur', 'João', 'Mariana', 'José', 'Amanda'];
        $resultado = "";
        foreach ($nomes as $nome) {
            $resultado .= "$nome <br>";
        }
        return $resultado;
    }

    // Questão 8
    public function ex8() {
        $dados = ['nome' => 'Arthur', 'idade' => 23, 'cidade' => 'Ribeirão Preto'];
        return "Nome: " . $dados['nome'] . " - Idade: " . $dados['idade'] . " - Cidade: " . $dados['cidade'];
    }

    // Questão 9
    public function ex9() {
        $numeros = [10, 20, 30, 40, 50];
        $soma = 0;
        foreach ($numeros as $n) {
            $soma += $n;
        }
        return "A soma total é: $soma";
    }

    // Questão 10
    public function ex10(Request $request) {
        $n1 = $request->input('n1', 50);
        $n2 = $request->input('n2', 40);

        $soma = $n1 + $n2;

        return "A soma de $n1 + $n2 é igual a: $soma";
    }
}
