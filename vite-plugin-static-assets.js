export function staticAssets() {
  return {
    name: 'static-assets',
    enforce: 'pre',
    resolveId(id) {
      // Перехватываем абсолютные пути к публичным ресурсам
      if (id.startsWith('/icons/') || id.startsWith('/photos/') || id === '/det_logo.svg' || id.startsWith('/fonts/')) {
        return id;
      }
      return null;
    },
    load(id) {
      // Для путей, начинающихся с /, просто возвращаем их как строку
      if (id.startsWith('/icons/') || id.startsWith('/photos/') || id === '/det_logo.svg' || id.startsWith('/fonts/')) {
        // Возвращаем путь как есть - он будет работать через publicDir
        return `export default '${id}';`;
      }
      return null;
    }
  };
}
