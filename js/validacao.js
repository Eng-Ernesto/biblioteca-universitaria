(function ($) {
  "use strict";

  function comprimento(texto) {
    return Array.from(texto).length;
  }

  function valorDoCampo($controlo) {
    var nome = $controlo.attr("name");
    var valor = $controlo.val() || "";
    if (nome === "mensagem" || nome === "resumo" || nome === "descricao") {
      return String(valor).replace(/^\s+|\s+$/g, "");
    }
    return String(valor).replace(/\s+/g, " ").replace(/^\s+|\s+$/g, "");
  }

  function definirErro($campo, mensagem) {
    var $controlo = $campo.find("input, select, textarea").first();
    var $erro = $campo.find(".erro").first();
    if (mensagem) {
      $campo.addClass("invalido");
      $controlo.attr("aria-invalid", "true");
      $erro.text(mensagem).prop("hidden", false);
    } else {
      $campo.removeClass("invalido");
      $controlo.removeAttr("aria-invalid");
      $erro.text("").prop("hidden", true);
    }
  }

  function validarCampo($campo) {
    var $controlo = $campo.find("input, select, textarea").first();
    if (!$controlo.length) {
      return true;
    }
    var nome = $controlo.attr("name");
    var valor = valorDoCampo($controlo);
    var mensagem = "";

    if (nome === "nome") {
      if (comprimento(valor) < 3) {
        mensagem = "Indique o nome completo (pelo menos 3 caracteres).";
      } else if (comprimento(valor) > 120) {
        mensagem = "O nome pode ter no máximo 120 caracteres.";
      } else if (!/^[\p{L}\s'.-]+$/u.test(valor)) {
        mensagem = "Use letras no nome. Pode incluir espaços, apóstrofo ou hífen.";
      }
    } else if (nome === "numero") {
      if (!/^[A-Za-z0-9/-]{4,20}$/.test(valor)) {
        mensagem = "O número de estudante deve ter 4 a 20 letras ou dígitos.";
      }
    } else if (nome === "email") {
      if (comprimento(valor) > 120 || !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(valor)) {
        mensagem = "Indique um email válido.";
      }
    } else if (nome === "telefone") {
      var digitos = valor.replace(/\D/g, "");
      if (!/^\+?[0-9][0-9 \-]{7,20}$/.test(valor) || digitos.length < 9 || digitos.length > 15) {
        mensagem = "Indique um telefone com o indicativo, por exemplo +244 923 000 000.";
      }
    } else if (nome === "curso") {
      if (valor === "") {
        mensagem = "Escolha um curso da lista.";
      }
    } else if (nome === "tipo") {
      if (valor !== "reserva" && valor !== "evento" && valor !== "contacto") {
        mensagem = "Escolha o tipo de pedido.";
      }
    } else if (nome === "livro") {
      if ($("#tipo").val() !== "reserva" || valor === "") {
        mensagem = "";
      } else if (comprimento(valor) < 3) {
        mensagem = "Se indicar o livro, escreva pelo menos o título (3 caracteres).";
      } else if (comprimento(valor) > 160) {
        mensagem = "O título pode ter no máximo 160 caracteres.";
      }
    } else if (nome === "mensagem") {
      if (comprimento(valor) < 10) {
        mensagem = "Escreva a mensagem (pelo menos 10 caracteres).";
      } else if (comprimento(valor) > 1000) {
        mensagem = "A mensagem pode ter no máximo 1000 caracteres.";
      }
    }

    definirErro($campo, mensagem);
    return mensagem === "";
  }

  function mostrarResumo($form) {
    var mensagens = [];
    $form.find(".campo .erro").each(function () {
      var texto = $(this).text();
      if (texto) {
        mensagens.push(texto);
      }
    });
    var $zona = $("#zona-erros");
    if (!$zona.length) {
      return;
    }
    if (!mensagens.length) {
      $zona.empty();
      return;
    }
    var $caixa = $("<div>", {
      class: "resumo-erros",
      role: "alert",
      tabindex: "-1"
    });
    $caixa.append($("<p>").text("Há campos por corrigir:"));
    var $lista = $("<ul>");
    $.each(mensagens, function (_, texto) {
      $lista.append($("<li>").text(texto));
    });
    $caixa.append($lista);
    $zona.empty().append($caixa);
  }

  function actualizarPedido() {
    var tipo = $("#tipo").val();
    var curso = $("#curso").val();
    var $nota = $("#nota-pedido");
    var $livro = $("#campo-livro");
    if (!$nota.length) {
      return;
    }
    if (tipo === "reserva") {
      var frase = "Pedido de reserva";
      if (curso) {
        frase += " para " + curso;
      }
      frase += ". Confirme os dados e indique o livro, se já souber qual é.";
      $("#nota-pedido-texto").text(frase);
      $nota.prop("hidden", false);
      $livro.prop("hidden", false);
    } else {
      $nota.prop("hidden", true);
      $livro.prop("hidden", true);
      if ($livro.length) {
        definirErro($livro, "");
      }
    }
  }

  $(function () {
    var $form = $("#formulario-contacto");
    if ($form.length) {
      actualizarPedido();
      $form.on("change", "#tipo, #curso", actualizarPedido);
      $form.on("blur", "input, select, textarea", function () {
        $(this).data("tocado", true);
        validarCampo($(this).closest(".campo"));
        mostrarResumo($form);
      });
      $form.on("input change", "input, select, textarea", function () {
        var $campo = $(this).closest(".campo");
        if ($campo.hasClass("invalido") || $(this).data("tocado")) {
          validarCampo($campo);
          mostrarResumo($form);
        }
      });
      $form.on("submit", function (evento) {
        var valido = true;
        $form.find(".campo").each(function () {
          if (!validarCampo($(this))) {
            valido = false;
          }
        });
        mostrarResumo($form);
        if (!valido) {
          evento.preventDefault();
          var $primeiro = $form.find(".invalido input, .invalido select, .invalido textarea").first();
          if ($primeiro.length) {
            $primeiro.trigger("focus");
          }
        }
      });
    }

    $(document).on("submit", "form[data-confirmar]", function (evento) {
      var mensagem = $(this).attr("data-confirmar") || "Confirmar esta acção?";
      if (!window.confirm(mensagem)) {
        evento.preventDefault();
      }
    });
  });
}(jQuery));
