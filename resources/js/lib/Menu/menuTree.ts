import type { MenuFolderNode, MenuItemNode } from '@/types';

/** フォルダの子孫に現在地のアイテムがあるか(フォルダの初めの開き具合。現在地 = docs の 設計/メニュー/表示.md 3.3.2) */
export function folderContainsCurrent(
    folder: MenuFolderNode,
    isCurrentItem: (item: MenuItemNode) => boolean,
): boolean {
    return folder.children.some((node) =>
        node.type === 'item'
            ? isCurrentItem(node)
            : folderContainsCurrent(node, isCurrentItem),
    );
}
