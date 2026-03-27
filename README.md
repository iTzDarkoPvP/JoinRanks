# 🎉 JoinRanks

Un plugin esencial y elegante para **PocketMine-MP (API 1.0.0 - 2.0.0)** diseñado para personalizar los mensajes de entrada al servidor según el **rango** del jugador. Integrado nativamente con **PurePerms**, permite anunciar la llegada de VIPs, Admins, YouTubers y otros rangos con estilos únicos, colores y formatos distintivos, mejorando la experiencia de bienvenida y el reconocimiento de la comunidad.

Ideal para servidores **Survival, Factions, SkyBlock o Network** que desean destacar la jerarquía de sus jugadores desde el primer momento.

---

### ⚡ Funcionalidades Principales

*   **📢 Mensajes de Entrada por Rango:**
    Configura textos exclusivos para cada grupo definido en PurePerms. Cada rango tiene su propio formato, color y estilo de mensaje al conectar.
*   **🔗 Integración con PurePerms:**
    Detecta automáticamente el grupo del jugador al unirse. Si el jugador no tiene un rango configurado o PurePerms no está instalado, el plugin se desactiva seguro para evitar errores.
*   **🎨 Personalización Total:**
    Utiliza códigos de formato (`§`) para crear mensajes con negritas, colores personalizados y separadores visuales profesionales.
*   **⚡ Variables Dinámicas:**
    Soporta la variable `{player}` que se reemplaza automáticamente con el nombre del usuario que acaba de entrar.
*   **🛡️ Estabilidad Garantizada:**
    Verificación de dependencias al inicio: si **PurePerms** no está cargado, el plugin se deshabilita limpiamente sin crashear el servidor.

---

### ⚙️ Configuración Rápida

El plugin utiliza un único archivo `config.yml` para gestionar los anuncios:

*   **`config.yml`:**
    En la sección `rango-mensajes`, define el mensaje para cada grupo existente en tu servidor. La clave debe coincidir exactamente con el nombre del rango en PurePerms.

> **Ejemplo de configuración:**
> ```yaml
> rango-mensajes:
>   VIP: "§l§bVIP §l§8| §r§b{player} §fha entrado al servidor"
>   Admin: "§c§lADMIN §8| §r§c{player} §fse ha conectado"
>   YouTuber: "§6§lYT §8| §r§e{player} §fha llegado con estilo"
> ```

---

### 📜 Requisitos Indispensables

*   **Servidor:** PocketMine-MP
*   **API Compatible:** `1.0.0`, `2.0.0`
*   **Dependencia Obligatoria:** **PurePerms** (El plugin no funcionará sin este plugin instalado y cargado).

---

> **👨‍💻 Autor:** iTzDarkoPvP  
> **📅 Versión:** 1.0.0  
> **✨ Nota:** Asegúrate de que los nombres de los rangos en `config.yml` sean idénticos a los configurados en PurePerms.

¡Da la bienvenida a tus jugadores con estilo usando **JoinRanks**! 🚀🎉
