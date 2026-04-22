import { z } from "zod";

export const ProductSchema = z.object({
    name: z.string()
        .min(3, "Nama produk minimal 3 karakter")
        .max(100, "Nama produk terlalu panjang"),
    price: z.number()
        .positive("Harga harus lebih besar dari 0")
        .int("Harga harus berupa angka bulat")
});

export type CreateProductRequest = z.infer<typeof ProductSchema>;

export type UpdateProductRequest = z.infer<typeof ProductUpdateSchema>;
export const ProductUpdateSchema = ProductSchema.partial();

export const formatProductResponse = (product: any) => {
    return {
        id: product.id,
        name: product.name,
        price: product.price,
    };
};
