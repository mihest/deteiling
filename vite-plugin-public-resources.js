import { fileURLToPath } from 'url';
import path from 'path';
import fs from 'fs';

const __dirname = path.dirname(fileURLToPath(import.meta.url));

export function publicResources() {
  return {
    name: 'public-resources',
    enforce: 'pre',
    resolveId(id) {
      // Перехватываем абсолютные пути к публичным ресурсам при импорте
      if (id.startsWith('/icons/') || id.startsWith('/photos/') || id === '/det_logo.svg' || id.startsWith('/fonts/')) {
        // Возвращаем виртуальный ID для обработки
        return `\0public-resource:${id}`;
      }
      return null;
    },
    load(id) {
      // Обрабатываем виртуальные ID
      if (id.startsWith('\0public-resource:')) {
        const realPath = id.replace('\0public-resource:', '');
        const publicPath = path.resolve(__dirname, 'public', realPath.slice(1));
        
        // Проверяем существование файла
        if (fs.existsSync(publicPath)) {
          // Возвращаем путь как строку для использования в src атрибутах
          // Используем ?url чтобы Vite обработал это как статический ресурс
          return `export default '${realPath}';`;
        } else {
          console.warn(`Public resource not found: ${publicPath}`);
          return `export default '${realPath}';`; // Все равно возвращаем путь
        }
      }
      return null;
    }
  };
}
