import { useEffect } from "react";
import { router, usePage } from "@inertiajs/react";
import { toast } from "sonner";

type Flash = ReturnType<typeof usePage>["flash"];

// Inertia entrega el mismo objeto flash al cargar la página y en el evento,
// así que recordamos cuáles se han mostrado para no repetir el toast.
const shown = new WeakSet<object>();

function showFlashToasts(flash: Flash) {
    if (!flash || shown.has(flash)) return;
    shown.add(flash);

    if (flash.success) {
        toast.success(
            flash.success,
            flash.undo
                ? {
                      duration: 6000,
                      action: {
                          label: "Deshacer",
                          onClick: () =>
                              router.patch(
                                  flash.undo!,
                                  {},
                                  { preserveScroll: true },
                              ),
                      },
                  }
                : undefined,
        );
    }

    if (flash.error) {
        toast.error(flash.error);
    }
}

export function useFlashToasts() {
    const { flash } = usePage();

    // Carga completa de la página: enlace de verificación del email, vuelta de Stripe…
    useEffect(() => {
        showFlashToasts(flash);
    }, []);

    // Visitas de Inertia: se dispara en cada respuesta con datos flash, aunque el mensaje se repita
    useEffect(
        () =>
            router.on("flash", (event) => showFlashToasts(event.detail.flash)),
        [],
    );
}
