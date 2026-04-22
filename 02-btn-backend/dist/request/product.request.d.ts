import { z } from "zod";
export declare const ProductSchema: z.ZodObject<{
    name: z.ZodString;
    price: z.ZodNumber;
}, z.core.$strip>;
export type CreateProductRequest = z.infer<typeof ProductSchema>;
export type UpdateProductRequest = z.infer<typeof ProductUpdateSchema>;
export declare const ProductUpdateSchema: z.ZodObject<{
    name: z.ZodOptional<z.ZodString>;
    price: z.ZodOptional<z.ZodNumber>;
}, z.core.$strip>;
export declare const formatProductResponse: (product: any) => {
    id: any;
    name: any;
    price: any;
};
//# sourceMappingURL=product.request.d.ts.map